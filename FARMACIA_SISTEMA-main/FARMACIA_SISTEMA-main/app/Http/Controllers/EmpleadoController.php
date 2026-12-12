<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $empleados = Empleado::query()
            ->with(['usuario', 'sucursal'])
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $query->where(function ($query) use ($normalizedSearch) {
                    $query->whereRaw("LOWER(REPLACE(nombres, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw("LOWER(REPLACE(apellidos, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw("LOWER(REPLACE(numero_doc, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw("LOWER(REPLACE(telefono, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereHas('usuario', function ($userQuery) use ($normalizedSearch) {
                            $userQuery->whereRaw("LOWER(REPLACE(email, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%']);
                        })
                        ->orWhereHas('sucursal', function ($sucursalQuery) use ($normalizedSearch) {
                            $sucursalQuery->whereRaw("LOWER(REPLACE(nombre, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%']);
                        });
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $sucursales = Sucursal::query()->orderBy('nombre')->get();

        return view('admin.empleados.index', compact('empleados', 'search', 'sucursales'));
    }

    public function store(Request $request)
    {
        $request->merge($this->normalizedInput($request));

        $validated = $this->validateWithBag('createEmpleado', $request, $this->rules(), $this->messages());

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => trim($validated['nombres'] . ' ' . $validated['apellidos']),
                'email' => $validated['email'],
                'password' => $validated['numero_doc'],
            ]);

            $user->assignRole(Role::findOrCreate('VENDEDOR', 'web'));

            if ($request->hasFile('avatar')) {
                $validated['avatar'] = $request->file('avatar')->store('empleados', 'public');
            }

            unset($validated['email']);
            $validated['usuario_id'] = $user->id;

            Empleado::create($validated);
        });

        return redirect()->route('admin.empleados.index')->with('success', 'Empleado creado correctamente.');
    }

    public function update(Request $request, Empleado $empleado)
    {
        $request->merge($this->normalizedInput($request) + ['empleado_id' => $empleado->id]);

        $validated = $this->validateWithBag(
            'updateEmpleado',
            $request,
            $this->rules($empleado),
            $this->messages()
        );

        $oldAvatar = $empleado->avatar;
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('empleados', 'public');
            $validated['avatar'] = $avatarPath;
        } else {
            unset($validated['avatar']);
        }

        try {
            DB::transaction(function () use ($empleado, $validated) {
                $user = $empleado->usuario;
                $user->name = trim($validated['nombres'] . ' ' . $validated['apellidos']);
                $user->email = $validated['email'];

                if ($empleado->numero_doc !== $validated['numero_doc']) {
                    $user->password = $validated['numero_doc'];
                }

                $user->save();
                unset($validated['email'], $validated['empleado_id']);
                $empleado->update($validated);
            });
        } catch (\Throwable $exception) {
            if ($avatarPath !== null && Storage::disk('public')->exists($avatarPath)) {
                Storage::disk('public')->delete($avatarPath);
            }

            throw $exception;
        }

        if ($avatarPath !== null && $oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('admin.empleados.index')->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy(Empleado $empleado)
    {
        if ($empleado->avatar && Storage::disk('public')->exists($empleado->avatar)) {
            Storage::disk('public')->delete($empleado->avatar);
        }

        $empleado->delete();

        return redirect()->route('admin.empleados.index')->with('success', 'Empleado eliminado correctamente.');
    }

    private function normalizedInput(Request $request): array
    {
        return [
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
            'nombres' => trim((string) $request->input('nombres', '')),
            'apellidos' => trim((string) $request->input('apellidos', '')),
            'numero_doc' => trim((string) $request->input('numero_doc', '')),
            'telefono' => trim((string) $request->input('telefono', '')),
            'direccion' => trim((string) $request->input('direccion', '')),
            'profesion' => trim((string) $request->input('profesion', '')),
        ];
    }

    private function rules(?Empleado $empleado = null): array
    {
        $documentRule = Rule::unique('empleados', 'numero_doc');
        if ($empleado !== null) {
            $documentRule->ignore($empleado->id);
        }

        return [
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($empleado) {
                    $query = User::query()->whereRaw('LOWER(email) = ?', [$value]);
                    if ($empleado) {
                        $query->where('id', '!=', $empleado->usuario_id);
                    }

                    if ($query->exists()) {
                        $fail('Este correo ya está registrado.');
                    }
                },
            ],
            'sucursal_id' => ['required', 'integer', Rule::exists('sucursales', 'id')],
            'nombres' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'tipo_doc' => ['required', Rule::in(['CI', 'DNI', 'RUC', 'PASAPORTE', 'OTRO'])],
            'numero_doc' => ['required', 'string', 'max:50', $documentRule],
            'telefono' => ['required', 'string', 'max:50'],
            'direccion' => ['required', 'string'],
            'profesion' => ['required', 'string', 'max:150'],
            'fecha_nacimiento' => ['required', 'date'],
            'genero' => ['required', Rule::in(['M', 'F'])],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ];
    }

    private function messages(): array
    {
        return [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.max' => 'El correo no puede superar los 255 caracteres.',
            'sucursal_id.required' => 'Selecciona una sucursal.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
            'nombres.required' => 'Los nombres son obligatorios.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'tipo_doc.required' => 'Selecciona el tipo de documento.',
            'tipo_doc.in' => 'El tipo de documento seleccionado no es válido.',
            'numero_doc.required' => 'El número de documento es obligatorio.',
            'numero_doc.unique' => 'Este número de documento ya está registrado.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'direccion.required' => 'La dirección es obligatoria.',
            'profesion.required' => 'La profesión es obligatoria.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no es válida.',
            'genero.required' => 'Selecciona el género.',
            'genero.in' => 'El género seleccionado no es válido.',
            'avatar.image' => 'El avatar debe ser una imagen.',
            'avatar.mimes' => 'El avatar debe ser JPG, PNG o WEBP.',
            'avatar.max' => 'El avatar no puede superar los 2 MB.',
            'estado.required' => 'Selecciona el estado del empleado.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ];
    }
}

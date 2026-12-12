<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $users = User::query()
            ->with('roles')
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $query->where(function ($query) use ($normalizedSearch) {
                    $query->whereRaw("LOWER(REPLACE(name, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw("LOWER(REPLACE(email, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%']);
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::query()->where('guard_name', 'web')->orderBy('name')->get();

        return view('admin.usuarios.index', compact('users', 'search', 'roles'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $this->validateWithBag('createUser', $request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (User::query()->whereRaw('LOWER(email) = ?', [$value])->exists()) {
                        $fail('Este correo ya está registrado.');
                    }
                },
            ],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->where('guard_name', 'web'),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'role_id.required' => 'Selecciona un rol para el usuario.',
            'role_id.exists' => 'El rol seleccionado no es válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $role = Role::query()->findOrFail($validated['role_id']);
        unset($validated['role_id']);

        $user = User::create($validated);
        $user->assignRole($role);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, User $user)
    {
        $request->merge([
            'user_id' => $user->id,
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $this->validateWithBag('updateUser', $request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($user) {
                    if (User::query()
                        ->whereRaw('LOWER(email) = ?', [$value])
                        ->where('id', '!=', $user->id)
                        ->exists()) {
                        $fail('Este correo ya está registrado.');
                    }
                },
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Ingresa un correo válido.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes eliminar el usuario con el que has iniciado sesión.');
        }

        $user->delete();

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    private const ALLOWED_ROLES = ['SUPER ADMIN', 'ADMINISTRADOR', 'VENDEDOR'];

    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $roles = Role::query()
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $query->whereRaw(
                    "LOWER(REPLACE(name, ' ', '')) LIKE ?",
                    ['%' . $normalizedSearch . '%']
                );
            })
            ->orderBy('id','asc')
            ->paginate(10)
            ->withQueryString();

        return view('roles.index', compact('roles', 'search'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) {
                    if (!in_array(mb_strtoupper(trim($value)), self::ALLOWED_ROLES, true)) {
                        $fail('Solo puedes usar los roles SUPER ADMIN, ADMINISTRADOR o VENDEDOR.');
                    }
                },
                function ($attribute, $value, $fail) {
                    $exists = Role::query()
                        ->where('guard_name', 'web')
                        ->whereRaw('LOWER(TRIM(name)) = LOWER(?)', [$value])
                        ->exists();

                    if ($exists) {
                        $fail('Este rol ya está registrado.');
                    }
                },
            ],
        ], [
            'name.required' => 'El nombre del rol es obligatorio.',
        ]);

        $validated['name'] = mb_strtoupper(trim($validated['name']));

        Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        return redirect()->route('admin.roles.index')->with('success', 'Rol creado correctamente.');
    }

    public function update(Request $request, Role $role)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) {
                    if (!in_array(mb_strtoupper(trim($value)), self::ALLOWED_ROLES, true)) {
                        $fail('Solo puedes usar los roles SUPER ADMIN, ADMINISTRADOR o VENDEDOR.');
                    }
                },
                function ($attribute, $value, $fail) use ($role) {
                    $exists = Role::query()
                        ->where('guard_name', 'web')
                        ->whereRaw('LOWER(TRIM(name)) = LOWER(?)', [$value])
                        ->where('id', '!=', $role->id)
                        ->exists();

                    if ($exists) {
                        $fail('Este rol ya está registrado.');
                    }
                },
            ],
        ], [
            'name.required' => 'El nombre del rol es obligatorio.',
        ]);

        $validated['name'] = mb_strtoupper(trim($validated['name']));

        $role->update([
            'name' => $validated['name'],
        ]);

        return redirect()->route('admin.roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, self::ALLOWED_ROLES, true)) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Los roles principales no pueden eliminarse.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}

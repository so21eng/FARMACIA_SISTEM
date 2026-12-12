<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Laboratorio;
use App\Models\Producto;

class Admin extends Controller
{
    public function index()
    {
        $summary = [
            'users' => User::query()->count(),
            'roles' => Role::query()->count(),
            'branches' => Sucursal::query()->count(),
            'categories' => Categoria::query()->count(),
            'laboratories' => Laboratorio::query()->count(),
            'products' => Producto::query()->count(),
            'activeBranches' => Sucursal::query()->where('estado', true)->count(),
            'inactiveBranches' => Sucursal::query()->where('estado', false)->count(),
            'employees' => Empleado::query()->count(),
            'activeEmployees' => Empleado::query()->where('estado', 'activo')->count(),
            'inactiveEmployees' => Empleado::query()->where('estado', 'inactivo')->count(),
        ];

        $ajuste = Ajuste::query()->first();
        $user = auth()->user();
        $employee = Empleado::query()
            ->with('sucursal')
            ->where('usuario_id', $user->id)
            ->first();
        $userRole = $user->getRoleNames()->first() ?: 'Acceso del sistema';

        return view('admin.index', compact('summary', 'ajuste', 'user', 'employee', 'userRole'));
    }
}
<?php

namespace Database\Seeders;

use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use RuntimeException;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        $sucursales = Sucursal::query()->pluck('id');

        if ($sucursales->isEmpty()) {
            throw new RuntimeException('No hay sucursales disponibles para crear los empleados.');
        }

        $rol = Role::findOrCreate('VENDEDOR', 'web');

        for ($numero = 1; $numero <= 10; $numero++) {
            $numeroDocumento = sprintf('EMP-DEMO-%04d', $numero);

            if (Empleado::query()->where('numero_doc', $numeroDocumento)->exists()) {
                continue;
            }

            $nombres = 'Empleado';
            $apellidos = sprintf('Demo %04d', $numero);
            $usuario = User::query()->firstOrCreate(
                ['email' => sprintf('empleado%04d@farmacia.test', $numero)],
                [
                    'name' => $nombres . ' ' . $apellidos,
                    'password' => Hash::make($numeroDocumento),
                ]
            );
            $usuario->assignRole($rol);

            Empleado::factory()->create([
                'usuario_id' => $usuario->id,
                'sucursal_id' => $sucursales->random(),
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'numero_doc' => $numeroDocumento,
            ]);
        }
    }
}

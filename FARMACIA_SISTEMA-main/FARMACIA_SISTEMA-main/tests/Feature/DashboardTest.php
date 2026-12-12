<?php

namespace Tests\Feature;

use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_summary_cards_for_the_system_modules(): void
    {
        $admin = User::factory()->create();
        $employeeUser = User::factory()->create();
        $role = Role::create(['name' => 'EMPLEADO', 'guard_name' => 'web']);
        $employeeUser->assignRole($role);

        $branch = Sucursal::create([
            'nombre' => 'Sucursal Centro',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'estado' => true,
        ]);

        Empleado::create([
            'usuario_id' => $employeeUser->id,
            'sucursal_id' => $branch->id,
            'nombres' => 'Ana',
            'apellidos' => 'Pérez',
            'tipo_doc' => 'DNI',
            'numero_doc' => 'DASH-001',
            'telefono' => '555-9876',
            'direccion' => 'Calle Norte 10',
            'profesion' => 'Farmacéutica',
            'fecha_nacimiento' => '1990-05-10',
            'genero' => 'F',
            'estado' => 'activo',
        ]);

        Ajuste::create([
            'nombre' => 'Farmacia Central',
            'descripcion' => 'Atención farmacéutica',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'email' => 'contacto@farmacia.test',
            'divisa' => 'PEN',
        ]);
        Categoria::create(['nombre' => 'Medicamentos']);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Usuarios')
            ->assertSee('Empleados')
            ->assertSee('Sucursales')
            ->assertSee('Categorías')
            ->assertSee('Roles')
            ->assertSee('Configuración')
            ->assertSee('Lista')
            ->assertDontSee('Últimos empleados registrados')
            ->assertDontSee('contacto@farmacia.test');
    }
}

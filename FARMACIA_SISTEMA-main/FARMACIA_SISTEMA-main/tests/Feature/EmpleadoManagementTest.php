<?php

namespace Tests\Feature;

use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\User;
use Database\Seeders\EmpleadoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EmpleadoManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_empleado_creation_also_creates_user_with_employee_role_and_document_password(): void
    {
        $admin = User::factory()->create();
        $sucursal = Sucursal::create([
            'nombre' => 'Sucursal Centro',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'estado' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.empleados.store'), $this->empleadoData($sucursal))
            ->assertRedirect(route('admin.empleados.index'));

        $empleado = Empleado::query()->where('numero_doc', 'EMP-001')->firstOrFail();
        $this->assertSame($sucursal->id, $empleado->sucursal_id);
        $this->assertSame('activo', $empleado->estado);

        $usuario = User::query()->where('email', 'ana@example.test')->firstOrFail();
        $this->assertSame($usuario->id, $empleado->usuario_id);
        $this->assertSame('Ana María Pérez Soto', $usuario->name);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('EMP-001', $usuario->password));
        $this->assertTrue($usuario->hasRole('EMPLEADO'));
    }

    public function test_employee_document_number_must_be_unique(): void
    {
        $admin = User::factory()->create();
        $usuario = User::factory()->create();
        $sucursal = Sucursal::create([
            'nombre' => 'Sucursal Centro',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'estado' => true,
        ]);
        Empleado::create($this->empleadoData($sucursal) + ['usuario_id' => $usuario->id]);

        $data = $this->empleadoData($sucursal);
        $data['email'] = 'another@example.test';

        $this->actingAs($admin)
            ->post(route('admin.empleados.store'), $data)
            ->assertSessionHasErrorsIn('createEmpleado', [
                'numero_doc' => 'Este número de documento ya está registrado.',
            ]);
    }

    public function test_employee_can_be_searched_and_updated(): void
    {
        $admin = User::factory()->create();
        $usuario = User::factory()->create();
        $sucursal = Sucursal::create([
            'nombre' => 'Sucursal Centro',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'estado' => true,
        ]);
        $data = $this->empleadoData($sucursal);
        $data['email'] = $usuario->email;
        $empleado = Empleado::create($data + ['usuario_id' => $usuario->id]);

        $this->actingAs($admin)
            ->get(route('admin.empleados.index', ['search' => 'emp 001']))
            ->assertOk()
            ->assertSee('Ana María');

        $data = $this->empleadoData($sucursal);
        $data['email'] = $usuario->email;
        $data['numero_doc'] = $empleado->numero_doc;
        $data['nombres'] = 'Ana Lucía';
        $data['estado'] = 'inactivo';

        $this->actingAs($admin)
            ->put(route('admin.empleados.update', $empleado), $data)
            ->assertRedirect(route('admin.empleados.index'));

        $this->assertDatabaseHas('empleados', [
            'id' => $empleado->id,
            'nombres' => 'Ana Lucía',
            'estado' => 'inactivo',
        ]);

        $this->assertSame('Ana Lucía Pérez Soto', $usuario->fresh()->name);
    }

    public function test_employee_seeder_creates_ten_employees_and_is_idempotent(): void
    {
        Role::findOrCreate('EMPLEADO', 'web');
        Sucursal::create([
            'nombre' => 'Sucursal Centro',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'estado' => true,
        ]);

        $this->seed(EmpleadoSeeder::class);
        $this->seed(EmpleadoSeeder::class);

        $this->assertDatabaseCount('empleados', 10);
        $this->assertDatabaseCount('users', 10);

        $empleado = Empleado::query()->where('numero_doc', 'EMP-DEMO-0001')->firstOrFail();
        $this->assertTrue($empleado->usuario->hasRole('EMPLEADO'));
        $this->assertTrue(Hash::check('EMP-DEMO-0001', $empleado->usuario->password));
    }

    private function empleadoData(Sucursal $sucursal): array
    {
        return [
            'email' => 'ana@example.test',
            'sucursal_id' => $sucursal->id,
            'nombres' => 'Ana María',
            'apellidos' => 'Pérez Soto',
            'tipo_doc' => 'CI',
            'numero_doc' => 'EMP-001',
            'telefono' => '555-6789',
            'direccion' => 'Calle Norte 456',
            'profesion' => 'Farmacéutica',
            'fecha_nacimiento' => '1990-05-10',
            'genero' => 'F',
            'estado' => 'activo',
        ];
    }
}

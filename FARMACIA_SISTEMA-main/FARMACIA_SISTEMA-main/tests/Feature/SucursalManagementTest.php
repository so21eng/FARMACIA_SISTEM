<?php

namespace Tests\Feature;

use App\Models\Sucursal;
use App\Models\User;
use Database\Seeders\SucursalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SucursalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_sucursal_seeder_creates_five_records_without_duplicates(): void
    {
        $this->seed(SucursalSeeder::class);
        $this->seed(SucursalSeeder::class);

        $this->assertSame(5, Sucursal::query()->count());
    }

    public function test_sucursal_can_be_created_with_active_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.sucursales.store'), [
                'nombre' => 'Sucursal Centro',
                'direccion' => 'Av. Principal 123',
                'telefono' => '555-1234',
                'estado' => '1',
            ])
            ->assertRedirect(route('admin.sucursales.index'));

        $sucursal = Sucursal::query()->where('nombre', 'Sucursal Centro')->firstOrFail();
        $this->assertSame('Av. Principal 123', $sucursal->direccion);
        $this->assertSame('555-1234', $sucursal->telefono);
        $this->assertTrue($sucursal->estado);
    }

    public function test_sucursales_can_be_searched_by_address_or_phone(): void
    {
        $user = User::factory()->create();

        Sucursal::create([
            'nombre' => 'Sucursal Norte',
            'direccion' => 'Calle Azul 45',
            'telefono' => '555-9876',
            'estado' => true,
        ]);
        Sucursal::create([
            'nombre' => 'Sucursal Sur',
            'direccion' => 'Av. Central 89',
            'telefono' => '555-4321',
            'estado' => false,
        ]);

        $this->actingAs($user)
            ->get(route('admin.sucursales.index', ['search' => 'azul']))
            ->assertOk()
            ->assertSee('Sucursal Norte')
            ->assertDontSee('Sucursal Sur')
            ->assertSee('1 resultado encontrado');

        $this->actingAs($user)
            ->get(route('admin.sucursales.index', ['search' => '555-4321']))
            ->assertOk()
            ->assertSee('Sucursal Sur')
            ->assertDontSee('Sucursal Norte');
    }

    public function test_sucursal_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $sucursal = Sucursal::create([
            'nombre' => 'Sucursal Antigua',
            'direccion' => 'Dirección antigua',
            'telefono' => null,
            'estado' => true,
        ]);

        $this->actingAs($user)
            ->put(route('admin.sucursales.update', $sucursal), [
                'nombre' => 'Sucursal Actualizada',
                'direccion' => 'Dirección nueva',
                'telefono' => '555-0000',
                'estado' => '0',
            ])
            ->assertRedirect(route('admin.sucursales.index'));

        $this->assertDatabaseHas('sucursales', [
            'id' => $sucursal->id,
            'nombre' => 'Sucursal Actualizada',
            'direccion' => 'Dirección nueva',
            'telefono' => '555-0000',
            'estado' => 0,
        ]);

        $this->actingAs($user)
            ->delete(route('admin.sucursales.destroy', $sucursal))
            ->assertRedirect(route('admin.sucursales.index'));

        $this->assertDatabaseMissing('sucursales', ['id' => $sucursal->id]);
    }
}

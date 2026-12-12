<?php

namespace Tests\Feature;

use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use App\Models\User;
use Database\Seeders\SucursalSeeder;
use Database\Seeders\UbicacionFisicaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UbicacionFisicaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_ubicacion_fisica_seeder_is_idempotent(): void
    {
        $this->seed(SucursalSeeder::class);
        $this->seed(UbicacionFisicaSeeder::class);
        $this->seed(UbicacionFisicaSeeder::class);

        $this->assertSame(10, UbicacionFisica::query()->count());
    }

    public function test_ubicacion_fisica_can_be_created_and_searched(): void
    {
        $user = User::factory()->create();
        $sucursal = Sucursal::factory()->create(['nombre' => 'Sucursal Centro']);

        $this->actingAs($user)
            ->post(route('admin.ubicaciones.store'), [
                'sucursal_id' => $sucursal->id,
                'nombre' => 'Bodega Central',
                'descripcion' => 'Control de temperatura',
            ])
            ->assertRedirect(route('admin.ubicaciones.index'));

        $ubicacion = UbicacionFisica::query()->where('nombre', 'Bodega Central')->firstOrFail();
        $this->assertSame($sucursal->id, $ubicacion->sucursal_id);

        $this->actingAs($user)
            ->get(route('admin.ubicaciones.index', ['search' => 'temperatura']))
            ->assertOk()
            ->assertSee('Bodega Central')
            ->assertSee('Sucursal Centro');
    }

    public function test_ubicacion_fisica_requires_an_existing_branch_and_unique_branch_name(): void
    {
        $user = User::factory()->create();
        $sucursal = Sucursal::factory()->create();
        UbicacionFisica::create([
            'sucursal_id' => $sucursal->id,
            'nombre' => 'Bodega',
            'descripcion' => null,
        ]);

        $this->actingAs($user)
            ->from(route('admin.ubicaciones.index'))
            ->post(route('admin.ubicaciones.store'), [
                'sucursal_id' => $sucursal->id,
                'nombre' => 'Bodega',
            ])
            ->assertRedirect(route('admin.ubicaciones.index'))
            ->assertSessionHasErrorsIn('createUbicacion', ['nombre']);

        $this->actingAs($user)
            ->from(route('admin.ubicaciones.index'))
            ->post(route('admin.ubicaciones.store'), [
                'sucursal_id' => 99999,
                'nombre' => 'Otra ubicación',
            ])
            ->assertRedirect(route('admin.ubicaciones.index'))
            ->assertSessionHasErrorsIn('createUbicacion', ['sucursal_id']);
    }

    public function test_ubicacion_fisica_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $sucursal = Sucursal::factory()->create();
        $otraSucursal = Sucursal::factory()->create();
        $ubicacion = UbicacionFisica::create([
            'sucursal_id' => $sucursal->id,
            'nombre' => 'Almacén viejo',
            'descripcion' => 'Descripción anterior',
        ]);

        $this->actingAs($user)
            ->put(route('admin.ubicaciones.update', $ubicacion), [
                'sucursal_id' => $otraSucursal->id,
                'nombre' => 'Almacén renovado',
                'descripcion' => 'Descripción nueva',
            ])
            ->assertRedirect(route('admin.ubicaciones.index'));

        $this->assertDatabaseHas('ubicaciones_fisicas', [
            'id' => $ubicacion->id,
            'sucursal_id' => $otraSucursal->id,
            'nombre' => 'Almacén renovado',
            'descripcion' => 'Descripción nueva',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.ubicaciones.destroy', $ubicacion))
            ->assertRedirect(route('admin.ubicaciones.index'));

        $this->assertDatabaseMissing('ubicaciones_fisicas', ['id' => $ubicacion->id]);
    }
}

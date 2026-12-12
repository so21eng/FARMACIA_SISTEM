<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_pages_show_stock_entries_and_expiration_data(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Analgésicos']);
        $proveedor = Proveedor::create(['nombre' => 'Distribuidora Demo']);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'codigo_producto' => 'INV-001',
            'nombre_comercial' => 'Producto inventario',
            'nombre_generico' => 'Componente Demo',
        ]);
        $lote = Lote::create([
            'proveedor_id' => $proveedor->id,
            'codigo' => 'INV-LOTE-001',
            'fecha_vencimiento' => now()->addDays(20)->toDateString(),
        ]);
        $lote->productos()->attach($producto, [
            'cantidad' => 42,
            'costo_unitario' => 3.25,
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->get(route('admin.inventario.index'))
            ->assertOk()
            ->assertSee('42.00')
            ->assertSee('Producto inventario');

        $this->actingAs($user)
            ->get(route('admin.inventario.existencias'))
            ->assertOk()
            ->assertSee('Existencias por producto')
            ->assertSee('42.00');

        $this->actingAs($user)
            ->get(route('admin.inventario.resumen'))
            ->assertOk()
            ->assertSee('Resumen de existencias por categoría')
            ->assertSee('Analgésicos');

        $this->actingAs($user)
            ->get(route('admin.inventario.movimientos'))
            ->assertOk()
            ->assertSee('Entrada por lote')
            ->assertSee('INV-LOTE-001')
            ->assertSee('42.00');

        $this->actingAs($user)
            ->get(route('admin.inventario.kardex', ['producto_id' => $producto->id]))
            ->assertOk()
            ->assertSee('Kardex: Producto inventario')
            ->assertSee('42.00');

        $this->actingAs($user)
            ->get(route('admin.inventario.vencimientos'))
            ->assertOk()
            ->assertSee('INV-LOTE-001')
            ->assertSee('Vence en 20 días');

        $this->actingAs($user)
            ->get(route('admin.inventario.reportes'))
            ->assertOk()
            ->assertSee('Analgésicos')
            ->assertSee('42.00');
    }

    public function test_inventory_pages_require_authentication(): void
    {
        $this->get(route('admin.inventario.index'))->assertRedirect(route('login'));
        $this->get(route('admin.inventario.existencias'))->assertRedirect(route('login'));
    }

    public function test_adjustments_and_transfers_update_location_stock_atomically(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Analgésicos']);
        $proveedor = Proveedor::create(['nombre' => 'Distribuidora Demo']);
        $sucursal = Sucursal::create(['nombre' => 'Sucursal central', 'direccion' => 'Calle demo 123']);
        $ubicacionA = UbicacionFisica::create(['sucursal_id' => $sucursal->id, 'nombre' => 'Anaquel A']);
        $ubicacionB = UbicacionFisica::create(['sucursal_id' => $sucursal->id, 'nombre' => 'Anaquel B']);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'codigo_producto' => 'INV-002',
            'nombre_comercial' => 'Producto ajustable',
            'nombre_generico' => 'Componente Demo',
        ]);
        $lote = Lote::create([
            'proveedor_id' => $proveedor->id,
            'codigo' => 'INV-LOTE-002',
            'fecha_vencimiento' => now()->addYear()->toDateString(),
        ]);
        $lote->productos()->attach($producto, ['cantidad' => 20, 'costo_unitario' => 1.50]);

        $this->actingAs($user)
            ->from(route('admin.inventario.ajustes'))
            ->post(route('admin.inventario.ajustes.store'), [
                'producto_id' => $producto->id,
                'lote_producto_id' => $lote->productos()->firstOrFail()->pivot->id,
                'ubicacion_fisica_id' => $ubicacionA->id,
                'tipo' => 'entrada',
                'cantidad' => 5,
                'observacion' => 'Conteo físico inicial',
            ])
            ->assertRedirect(route('admin.inventario.ajustes'))
            ->assertSessionHasNoErrors();

        $this->actingAs($user)
            ->post(route('admin.inventario.ajustes.store'), [
                'producto_id' => $producto->id,
                'lote_producto_id' => $lote->productos()->firstOrFail()->pivot->id,
                'ubicacion_fisica_id' => $ubicacionA->id,
                'tipo' => 'salida',
                'cantidad' => 2,
                'observacion' => 'Producto dañado',
            ])
            ->assertRedirect(route('admin.inventario.ajustes'));

        $this->actingAs($user)
            ->from(route('admin.inventario.ajustes'))
            ->post(route('admin.inventario.ajustes.store'), [
                'producto_id' => $producto->id,
                'lote_producto_id' => $lote->productos()->firstOrFail()->pivot->id,
                'ubicacion_fisica_id' => $ubicacionA->id,
                'tipo' => 'salida',
                'cantidad' => 4,
                'observacion' => 'No debe permitir saldo negativo',
            ])
            ->assertRedirect(route('admin.inventario.ajustes'))
            ->assertSessionHasErrorsIn('adjustment', 'cantidad');

        $this->actingAs($user)
            ->from(route('admin.inventario.traslados'))
            ->post(route('admin.inventario.traslados.store'), [
                'producto_id' => $producto->id,
                'ubicacion_origen_id' => '',
                'ubicacion_destino_id' => $ubicacionA->id,
                'cantidad' => 10,
                'observacion' => 'Asignación del stock legado',
            ])
            ->assertRedirect(route('admin.inventario.traslados'));

        $this->actingAs($user)
            ->from(route('admin.inventario.traslados'))
            ->post(route('admin.inventario.traslados.store'), [
                'producto_id' => $producto->id,
                'ubicacion_origen_id' => $ubicacionA->id,
                'ubicacion_destino_id' => $ubicacionB->id,
                'cantidad' => 4,
            ])
            ->assertRedirect(route('admin.inventario.traslados'));

        $this->assertDatabaseHas('inventario_traslados', [
            'producto_id' => $producto->id,
            'ubicacion_origen_id' => $ubicacionA->id,
            'ubicacion_destino_id' => $ubicacionB->id,
            'cantidad' => 4,
        ]);
        $this->assertDatabaseCount('inventario_movimientos', 6);

        $this->actingAs($user)
            ->get(route('admin.inventario.existencias', ['ubicacion_id' => $ubicacionA->id]))
            ->assertOk()
            ->assertSee('9.00');

        $this->actingAs($user)
            ->get(route('admin.inventario.existencias', ['ubicacion_id' => $ubicacionB->id]))
            ->assertOk()
            ->assertSee('4.00');

        $this->actingAs($user)
            ->get(route('admin.inventario.existencias'))
            ->assertOk()
            ->assertSee('23.00');

        $this->actingAs($user)
            ->get(route('admin.inventario.ajustes'))
            ->assertOk()
            ->assertSee('Producto dañado')
            ->assertSee('Conteo físico inicial');

        $this->actingAs($user)
            ->get(route('admin.inventario.traslados'))
            ->assertOk()
            ->assertSee('Asignación del stock legado')
            ->assertSee('Anaquel B');
    }
}

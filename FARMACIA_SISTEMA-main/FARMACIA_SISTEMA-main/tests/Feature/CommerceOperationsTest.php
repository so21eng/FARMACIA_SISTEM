<?php

namespace Tests\Feature;

use App\Models\Caja;
use App\Models\CajaSesion;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_purchase_creates_supplier_lots_and_adds_stock(): void
    {
        $user = User::factory()->create();
        $supplier = Proveedor::create(['nombre' => 'Proveedor Compra']);
        $category = Categoria::create(['nombre' => 'Medicamentos']);
        $branch = Sucursal::create(['nombre' => 'Central', 'direccion' => 'Calle 1']);
        $location = UbicacionFisica::create(['sucursal_id' => $branch->id, 'nombre' => 'Estante A']);
        $product = Producto::create([
            'categoria_id' => $category->id,
            'codigo_producto' => 'BUY-001',
            'nombre_comercial' => 'Medicamento compra',
            'nombre_generico' => 'Componente',
        ]);
        $cash = Caja::create(['nombre' => 'Caja compra test', 'estado' => 'activa']);

        $this->actingAs($user)
            ->post(route('admin.cajas.open'), ['caja_id' => $cash->id, 'monto_inicial' => 100])
            ->assertRedirect(route('admin.cajas.index'));

        $this->actingAs($user)
            ->get(route('admin.compras.create'))
            ->assertOk()
            ->assertSee('Pago de la compra')
            ->assertSee('Productos recibidos');

        $this->actingAs($user)
            ->post(route('admin.compras.store'), [
                'proveedor_id' => $supplier->id,
                'codigo' => 'FAC-100',
                'comprada_en' => now()->format('Y-m-d H:i:s'),
                'metodo_pago' => 'efectivo',
                'ubicacion_fisica_id' => $location->id,
                'observacion' => 'Recepción completa',
                'productos' => [
                    ['id' => $product->id, 'cantidad' => 12, 'costo_unitario' => 2.50, 'fecha_vencimiento' => now()->addYear()->toDateString()],
                ],
            ])->assertRedirect();

        $this->assertDatabaseHas('compras', ['codigo' => 'FAC-100', 'total' => 30]);
        $this->assertDatabaseHas('caja_movimientos', ['tipo' => 'compra', 'monto' => 30]);
        $this->assertDatabaseHas('lote_producto', [
            'producto_id' => $product->id,
            'ubicacion_fisica_id' => $location->id,
            'cantidad' => 12,
            'costo_unitario' => 2.50,
        ]);
        $purchase = Compra::query()->where('codigo', 'FAC-100')->firstOrFail();
        $this->actingAs($user)
            ->get(route('admin.compras.index'))
            ->assertOk()
            ->assertSee('FAC-100')
            ->assertSee('Efectivo');
        $this->actingAs($user)
            ->get(route('admin.compras.show', $purchase))
            ->assertOk()
            ->assertSee('Medicamento compra')
            ->assertSee('Compra FAC-100');
        $this->actingAs($user)
            ->get(route('admin.inventario.existencias', ['ubicacion_id' => $location->id]))
            ->assertOk()
            ->assertSee('12.00');
        $this->actingAs($user)
            ->get(route('admin.cajas.index'))
            ->assertOk()
            ->assertSee('70.00');
    }

    public function test_sale_uses_fefo_stock_and_cash_close_calculates_difference(): void
    {
        $user = User::factory()->create();
        $supplier = Proveedor::create(['nombre' => 'Proveedor Venta']);
        $category = Categoria::create(['nombre' => 'Medicamentos']);
        $branch = Sucursal::create(['nombre' => 'Central', 'direccion' => 'Calle 1']);
        $location = UbicacionFisica::create(['sucursal_id' => $branch->id, 'nombre' => 'Estante B']);
        $product = Producto::create([
            'categoria_id' => $category->id,
            'codigo_producto' => 'SALE-001',
            'nombre_comercial' => 'Medicamento venta',
            'nombre_generico' => 'Componente',
            'precio_venta' => 10,
        ]);
        $firstLot = Lote::create([
            'proveedor_id' => $supplier->id,
            'codigo' => 'SALE-LOTE-1',
            'fecha_vencimiento' => now()->addDays(30)->toDateString(),
        ]);
        $firstLot->productos()->attach($product, ['cantidad' => 3, 'costo_unitario' => 4, 'ubicacion_fisica_id' => $location->id]);
        $secondLot = Lote::create([
            'proveedor_id' => $supplier->id,
            'codigo' => 'SALE-LOTE-2',
            'fecha_vencimiento' => now()->addDays(90)->toDateString(),
        ]);
        $secondLot->productos()->attach($product, ['cantidad' => 5, 'costo_unitario' => 5, 'ubicacion_fisica_id' => $location->id]);
        $cash = Caja::create(['nombre' => 'Caja test', 'estado' => 'activa']);

        $this->actingAs($user)
            ->post(route('admin.cajas.open'), ['caja_id' => $cash->id, 'monto_inicial' => 100])
            ->assertRedirect(route('admin.cajas.index'));
        $session = CajaSesion::query()->where('caja_id', $cash->id)->firstOrFail();
        $this->actingAs($user)->get(route('admin.cajas.index'))->assertOk()->assertSee('Efectivo esperado');
        $this->actingAs($user)->get(route('admin.ventas.create'))->assertOk()->assertSee('Método de pago');

        $this->actingAs($user)
            ->post(route('admin.ventas.store'), [
                'ubicacion_fisica_id' => $location->id,
                'metodo_pago' => 'efectivo',
                'productos' => [['id' => $product->id, 'cantidad' => 4]],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('venta_detalles', [
            'producto_id' => $product->id,
            'lote_producto_id' => $firstLot->productos()->firstOrFail()->pivot->id,
            'cantidad' => 3,
        ]);
        $this->assertDatabaseHas('venta_detalles', [
            'producto_id' => $product->id,
            'lote_producto_id' => $secondLot->productos()->firstOrFail()->pivot->id,
            'cantidad' => 1,
        ]);
        $this->assertDatabaseHas('caja_movimientos', [
            'caja_sesion_id' => $session->id,
            'tipo' => 'venta',
            'monto' => 40,
        ]);
        $sale = Venta::query()->firstOrFail();
        $this->actingAs($user)
            ->get(route('admin.ventas.index'))
            ->assertOk()
            ->assertSee($sale->codigo);
        $this->actingAs($user)
            ->get(route('admin.ventas.show', $sale))
            ->assertOk()
            ->assertSee('Medicamento venta')
            ->assertSee('40.00');

        $this->actingAs($user)
            ->put(route('admin.cajas.close', $session), ['monto_contado' => 140])
            ->assertRedirect(route('admin.cajas.index'));

        $this->assertDatabaseHas('caja_sesiones', [
            'id' => $session->id,
            'monto_esperado' => 140,
            'monto_contado' => 140,
            'diferencia' => 0,
            'estado' => 'cerrada',
        ]);
        $this->actingAs($user)
            ->get(route('admin.inventario.existencias', ['ubicacion_id' => $location->id]))
            ->assertOk()
            ->assertSee('4.00');
    }

    public function test_sales_require_open_cash_and_reject_expired_or_missing_stock(): void
    {
        $user = User::factory()->create();
        $category = Categoria::create(['nombre' => 'Medicamentos']);
        $product = Producto::create([
            'categoria_id' => $category->id,
            'codigo_producto' => 'SALE-002',
            'nombre_comercial' => 'Medicamento sin stock',
            'nombre_generico' => 'Componente',
            'precio_venta' => 5,
        ]);
        $productWithoutPrice = Producto::create([
            'categoria_id' => $category->id,
            'codigo_producto' => 'SALE-PENDING',
            'nombre_comercial' => 'Producto pendiente',
            'nombre_generico' => 'Componente pendiente',
        ]);

        $this->actingAs($user)
            ->get(route('admin.ventas.create'))
            ->assertOk()
            ->assertSee('Abrir caja')
            ->assertDontSee('Agregar producto')
            ->assertSee('SALE-PENDING — Producto pendiente (Falta precio de venta)')
            ->assertSee('value="' . $productWithoutPrice->id . '" data-price="" disabled', false)
            ->assertSee('id="register-sale" type="submit" class="btn btn-primary" disabled', false);

        $this->actingAs($user)
            ->from(route('admin.ventas.create'))
            ->post(route('admin.ventas.store'), [
                'metodo_pago' => 'efectivo',
                'productos' => [['id' => $product->id, 'cantidad' => 1]],
            ])
            ->assertRedirect(route('admin.ventas.create'))
            ->assertSessionHasErrorsIn('sale', 'caja');

        $supplier = Proveedor::create(['nombre' => 'Proveedor expirado']);
        $expiredLot = Lote::create([
            'proveedor_id' => $supplier->id,
            'codigo' => 'SALE-EXP-001',
            'fecha_vencimiento' => now()->subDay()->toDateString(),
        ]);
        $expiredLot->productos()->attach($product, ['cantidad' => 5, 'costo_unitario' => 1]);
        $cash = Caja::create(['nombre' => 'Caja expired test', 'estado' => 'activa']);

        $this->actingAs($user)
            ->post(route('admin.cajas.open'), ['caja_id' => $cash->id, 'monto_inicial' => 0])
            ->assertRedirect(route('admin.cajas.index'));
        $this->actingAs($user)
            ->from(route('admin.ventas.create'))
            ->post(route('admin.ventas.store'), [
                'metodo_pago' => 'efectivo',
                'productos' => [['id' => $product->id, 'cantidad' => '0.00144']],
            ])
            ->assertRedirect(route('admin.ventas.create'))
            ->assertSessionHasErrorsIn('sale', 'productos.0.cantidad');
        $this->actingAs($user)
            ->from(route('admin.ventas.create'))
            ->post(route('admin.ventas.store'), [
                'metodo_pago' => 'efectivo',
                'productos' => [['id' => $product->id, 'cantidad' => 1]],
            ])
            ->assertRedirect(route('admin.ventas.create'))
            ->assertSessionHasErrorsIn('sale', 'productos');
        $this->assertDatabaseCount('ventas', 0);
    }
}

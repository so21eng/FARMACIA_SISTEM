<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\FormaFarmaceutica;
use App\Models\Laboratorio;
use App\Models\Lote;
use App\Models\Presentacion;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_formas_and_presentaciones_can_be_managed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.formas-farmaceuticas.store'), ['nombre' => 'Tableta'])
            ->assertRedirect(route('admin.formas-farmaceuticas.index'));

        $this->actingAs($user)
            ->post(route('admin.presentaciones.store'), [
                'nombre' => 'Caja',
                'unidad' => '20 tabletas',
                'descripcion' => 'Envase individual',
            ])
            ->assertRedirect(route('admin.presentaciones.index'));

        $forma = FormaFarmaceutica::query()->where('nombre', 'Tableta')->firstOrFail();
        $presentacion = Presentacion::query()->where('nombre', 'Caja')->firstOrFail();

        $this->actingAs($user)->get(route('admin.formas-farmaceuticas.index'))->assertOk()->assertSee('Tableta');
        $this->actingAs($user)->get(route('admin.presentaciones.index'))->assertOk()->assertSee('20 tabletas');

        $this->actingAs($user)
            ->put(route('admin.formas-farmaceuticas.update', $forma), ['nombre' => 'Comprimido'])
            ->assertRedirect(route('admin.formas-farmaceuticas.index'));

        $this->actingAs($user)
            ->delete(route('admin.presentaciones.destroy', $presentacion))
            ->assertRedirect(route('admin.presentaciones.index'));

        $this->assertDatabaseHas('forma_farmaceuticas', ['id' => $forma->id, 'nombre' => 'Comprimido']);
        $this->assertDatabaseMissing('presentacions', ['id' => $presentacion->id]);
    }

    public function test_products_can_be_created_searched_and_protected_from_deletion_when_in_a_lot(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Analgésicos']);
        $laboratorio = Laboratorio::create(['nombre' => 'Laboratorio Demo']);
        $forma = FormaFarmaceutica::create(['nombre' => 'Tableta']);
        $presentacion = Presentacion::create(['nombre' => 'Caja', 'unidad' => '20 unidades']);
        $proveedor = Proveedor::create(['nombre' => 'Distribuidora Demo']);

        $this->actingAs($user)
            ->post(route('admin.productos.store'), [
                'categoria_id' => $categoria->id,
                'laboratorio_id' => $laboratorio->id,
                'forma_farmaceutica_id' => $forma->id,
                'presentacion_id' => $presentacion->id,
                'codigo_producto' => 'MED-001',
                'codigo_barra' => '750000000001',
                'nombre_comercial' => 'Producto Demo',
                'nombre_generico' => 'Componente Demo',
                'concentracion' => '100 mg',
                'accion_terapeutica' => 'Uso de demostración',
                'unidad_medida' => 'tableta',
                'usa_receta' => '1',
            ])
            ->assertRedirect(route('admin.productos.index'));

        $producto = Producto::query()->where('codigo_producto', 'MED-001')->firstOrFail();
        $this->assertTrue($producto->usa_receta);

        $this->actingAs($user)
            ->get(route('admin.productos.index', ['search' => 'MED-001']))
            ->assertOk()
            ->assertSee('Producto Demo')
            ->assertSee('Laboratorio Demo')
            ->assertSee('Ver Producto Demo')
            ->assertSee('Acción terapéutica');

        $lote = Lote::create([
            'proveedor_id' => $proveedor->id,
            'codigo' => 'LOTE-001',
            'fecha_vencimiento' => '2027-12-31',
        ]);
        $lote->productos()->attach($producto, ['cantidad' => 12, 'costo_unitario' => 2.50]);

        $this->actingAs($user)
            ->delete(route('admin.productos.destroy', $producto))
            ->assertRedirect(route('admin.productos.index'))
            ->assertSessionHas('deleteBlocked', [
                'product' => 'Producto Demo',
                'relations' => [
                    ['count' => 1, 'label' => 'lote asociado'],
                ],
            ]);

        $this->actingAs($user)
            ->get(route('admin.productos.index'))
            ->assertOk()
            ->assertSee('No se puede eliminar')
            ->assertSee('1 lote asociado')
            ->assertSee('product-delete-blocked-dialog');

        $this->assertDatabaseHas('productos', ['id' => $producto->id]);
    }

    public function test_product_without_lots_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Analgésicos']);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'codigo_producto' => 'MED-002',
            'nombre_comercial' => 'Producto sin lote',
            'nombre_generico' => 'Componente Demo',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.productos.destroy', $producto))
            ->assertRedirect(route('admin.productos.index'))
            ->assertSessionHas('success', 'Producto eliminado correctamente.');

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_product_image_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Analgésicos']);

        $this->actingAs($user)
            ->post(route('admin.productos.store'), [
                'categoria_id' => $categoria->id,
                'codigo_producto' => 'MED-IMG-001',
                'nombre_comercial' => 'Producto con imagen',
                'nombre_generico' => 'Componente Demo',
                'imagen' => UploadedFile::fake()->image('producto.png'),
            ])
            ->assertRedirect(route('admin.productos.index'));

        $producto = Producto::query()->where('codigo_producto', 'MED-IMG-001')->firstOrFail();
        $imagenAnterior = $producto->imagen;
        $this->assertNotNull($imagenAnterior);
        Storage::disk('public')->assertExists($imagenAnterior);

        $this->actingAs($user)
            ->get(route('admin.productos.index'))
            ->assertOk()
            ->assertSee('storage/' . $imagenAnterior);

        $this->actingAs($user)
            ->put(route('admin.productos.update', $producto), [
                'categoria_id' => $categoria->id,
                'codigo_producto' => 'MED-IMG-001',
                'nombre_comercial' => 'Producto con imagen',
                'nombre_generico' => 'Componente Demo',
                'imagen' => UploadedFile::fake()->image('producto-nuevo.png'),
            ])
            ->assertRedirect(route('admin.productos.index'));

        $producto->refresh();
        $this->assertNotSame($imagenAnterior, $producto->imagen);
        Storage::disk('public')->assertMissing($imagenAnterior);
        Storage::disk('public')->assertExists($producto->imagen);

        $this->actingAs($user)
            ->delete(route('admin.productos.destroy', $producto))
            ->assertRedirect(route('admin.productos.index'));

        Storage::disk('public')->assertMissing($producto->imagen);
    }

    public function test_supplier_and_multi_product_lots_can_be_managed(): void
    {
        $user = User::factory()->create();
        $proveedor = Proveedor::create(['nombre' => 'Distribuidora Demo']);
        $categoria = Categoria::create(['nombre' => 'Cuidado personal']);
        $productoA = Producto::create([
            'categoria_id' => $categoria->id,
            'codigo_producto' => 'DEMO-001',
            'nombre_comercial' => 'Producto A',
            'nombre_generico' => 'Demo A',
        ]);
        $productoB = Producto::create([
            'categoria_id' => $categoria->id,
            'codigo_producto' => 'DEMO-002',
            'nombre_comercial' => 'Producto B',
            'nombre_generico' => 'Demo B',
        ]);

        $this->actingAs($user)
            ->post(route('admin.lotes.store'), [
                'proveedor_id' => $proveedor->id,
                'codigo' => 'LOTE-2026-001',
                'fecha_vencimiento' => '2027-12-31',
                'productos' => [
                    $productoA->id => ['id' => $productoA->id, 'cantidad' => '10', 'costo_unitario' => '2.50'],
                    $productoB->id => ['id' => $productoB->id, 'cantidad' => '5', 'costo_unitario' => '4.00'],
                ],
            ])
            ->assertRedirect(route('admin.lotes.index'));

        $lote = Lote::query()->where('codigo', 'LOTE-2026-001')->firstOrFail();
        $this->assertCount(2, $lote->productos);

        $this->actingAs($user)
            ->get(route('admin.lotes.index', ['search' => 'Distribuidora']))
            ->assertOk()
            ->assertSee('LOTE-2026-001')
            ->assertSee('Ver productos')
            ->assertDontSee('Editar lote')
            ->assertDontSee('Eliminar lote')
            ->assertDontSee('bi-pencil-square')
            ->assertDontSee('bi-trash');

        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.lotes.edit'));
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.lotes.update'));
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.lotes.destroy'));
        $this->assertDatabaseHas('lote_producto', ['lote_id' => $lote->id, 'producto_id' => $productoA->id, 'cantidad' => 10]);
        $this->assertDatabaseHas('lote_producto', ['lote_id' => $lote->id, 'producto_id' => $productoB->id, 'cantidad' => 5]);
    }

    public function test_supplier_form_and_catalog_create_forms_render(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Categoría demo']);
        FormaFarmaceutica::create(['nombre' => 'Cápsula']);
        Presentacion::create(['nombre' => 'Frasco']);

        $this->actingAs($user)
            ->get(route('admin.proveedores.index'))
            ->assertOk()
            ->assertSee('Nuevo proveedor');

        $this->actingAs($user)
            ->post(route('admin.proveedores.store'), [
                'nombre' => 'Proveedor sin datos opcionales',
                'email' => '',
            ])
            ->assertRedirect(route('admin.proveedores.index'));

        $this->actingAs($user)
            ->get(route('admin.productos.create'))
            ->assertOk()
            ->assertSee('Categoría demo')
            ->assertSee('Cápsula')
            ->assertSee('Frasco')
            ->assertSee('Imagen del producto')
            ->assertSee('multipart/form-data');

        $this->actingAs($user)
            ->get(route('admin.lotes.create'))
            ->assertOk()
            ->assertSee('Proveedor sin datos opcionales');

        $this->assertDatabaseHas('categorias', ['id' => $categoria->id]);
    }
}

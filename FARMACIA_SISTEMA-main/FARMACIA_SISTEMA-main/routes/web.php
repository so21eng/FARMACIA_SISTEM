<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::redirect('/', '/login');

Auth::routes();

Route::get('/home', [App\Http\Controllers\Admin::class, 'index'])->name('home')->middleware('auth');
Route::get('/admin', [App\Http\Controllers\Admin::class, 'index'])->name('admin.index')->middleware('auth');
Route::view('/admin/perfil', 'admin.perfil')->name('admin.perfil')->middleware('auth');

// Rutas para ajustes
Route::middleware(['auth', 'role:SUPER ADMIN|ADMINISTRADOR'])->group(function () {
    Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'index'])->name('admin.ajustes.index');
    Route::post('/admin/ajustes/create', [App\Http\Controllers\AjusteController::class, 'store'])->name('admin.ajustes.store');

    // Rutas para roles
    Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index');
    Route::post('/admin/roles', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store');
    Route::put('/admin/roles/{role}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update');
    Route::delete('/admin/roles/{role}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy');

    // Rutas para usuarios
    Route::get('/admin/usuarios', [App\Http\Controllers\UserController::class, 'index'])->name('admin.usuarios.index');
    Route::post('/admin/usuarios', [App\Http\Controllers\UserController::class, 'store'])->name('admin.usuarios.store');
    Route::put('/admin/usuarios/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.usuarios.update');
    Route::delete('/admin/usuarios/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.usuarios.destroy');

    // Rutas para sucursales
    Route::get('/admin/sucursales', [App\Http\Controllers\SucursalController::class, 'index'])->name('admin.sucursales.index');
    Route::post('/admin/sucursales', [App\Http\Controllers\SucursalController::class, 'store'])->name('admin.sucursales.store');
    Route::put('/admin/sucursales/{sucursal}', [App\Http\Controllers\SucursalController::class, 'update'])->name('admin.sucursales.update');
    Route::delete('/admin/sucursales/{sucursal}', [App\Http\Controllers\SucursalController::class, 'destroy'])->name('admin.sucursales.destroy');

    // Rutas para ubicaciones físicas
    Route::get('/admin/ubicaciones', [App\Http\Controllers\UbicacionFisicaController::class, 'index'])->name('admin.ubicaciones.index');
    Route::post('/admin/ubicaciones', [App\Http\Controllers\UbicacionFisicaController::class, 'store'])->name('admin.ubicaciones.store');
    Route::put('/admin/ubicaciones/{ubicacion}', [App\Http\Controllers\UbicacionFisicaController::class, 'update'])->name('admin.ubicaciones.update');
    Route::delete('/admin/ubicaciones/{ubicacion}', [App\Http\Controllers\UbicacionFisicaController::class, 'destroy'])->name('admin.ubicaciones.destroy');

    // Rutas para categorías
    Route::get('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'index'])->name('admin.categorias.index');
    Route::post('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'store'])->name('admin.categorias.store');
    Route::put('/admin/categorias/{categoria}', [App\Http\Controllers\CategoriaController::class, 'update'])->name('admin.categorias.update');
    Route::delete('/admin/categorias/{categoria}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('admin.categorias.destroy');

    // Rutas para empleados
    Route::get('/admin/empleados', [App\Http\Controllers\EmpleadoController::class, 'index'])->name('admin.empleados.index');
    Route::post('/admin/empleados', [App\Http\Controllers\EmpleadoController::class, 'store'])->name('admin.empleados.store');
    Route::put('/admin/empleados/{empleado}', [App\Http\Controllers\EmpleadoController::class, 'update'])->name('admin.empleados.update');
    Route::delete('/admin/empleados/{empleado}', [App\Http\Controllers\EmpleadoController::class, 'destroy'])->name('admin.empleados.destroy');

    // Rutas para laboratorios
    Route::get('/admin/laboratorios', [App\Http\Controllers\LaboratorioController::class, 'index'])->name('admin.laboratorios.index');
    Route::post('/admin/laboratorios', [App\Http\Controllers\LaboratorioController::class, 'store'])->name('admin.laboratorios.store');
    Route::put('/admin/laboratorios/{laboratorio}', [App\Http\Controllers\LaboratorioController::class, 'update'])->name('admin.laboratorios.update');
    Route::delete('/admin/laboratorios/{laboratorio}', [App\Http\Controllers\LaboratorioController::class, 'destroy'])->name('admin.laboratorios.destroy');

    // Rutas para formas farmacéuticas
    Route::get('/admin/formas-farmaceuticas', [App\Http\Controllers\FormaFarmaceuticaController::class, 'index'])->name('admin.formas-farmaceuticas.index');
    Route::post('/admin/formas-farmaceuticas', [App\Http\Controllers\FormaFarmaceuticaController::class, 'store'])->name('admin.formas-farmaceuticas.store');
    Route::put('/admin/formas-farmaceuticas/{formaFarmaceutica}', [App\Http\Controllers\FormaFarmaceuticaController::class, 'update'])->name('admin.formas-farmaceuticas.update');
    Route::delete('/admin/formas-farmaceuticas/{formaFarmaceutica}', [App\Http\Controllers\FormaFarmaceuticaController::class, 'destroy'])->name('admin.formas-farmaceuticas.destroy');

    // Rutas para presentaciones
    Route::get('/admin/presentaciones', [App\Http\Controllers\PresentacionController::class, 'index'])->name('admin.presentaciones.index');
    Route::post('/admin/presentaciones', [App\Http\Controllers\PresentacionController::class, 'store'])->name('admin.presentaciones.store');
    Route::put('/admin/presentaciones/{presentacion}', [App\Http\Controllers\PresentacionController::class, 'update'])->name('admin.presentaciones.update');
    Route::delete('/admin/presentaciones/{presentacion}', [App\Http\Controllers\PresentacionController::class, 'destroy'])->name('admin.presentaciones.destroy');

    // Rutas para productos
    Route::get('/admin/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('admin.productos.index');
    Route::get('/admin/productos/crear', [App\Http\Controllers\ProductoController::class, 'create'])->name('admin.productos.create');
    Route::post('/admin/productos', [App\Http\Controllers\ProductoController::class, 'store'])->name('admin.productos.store');
    Route::get('/admin/productos/{producto}/editar', [App\Http\Controllers\ProductoController::class, 'edit'])->name('admin.productos.edit');
    Route::put('/admin/productos/{producto}', [App\Http\Controllers\ProductoController::class, 'update'])->name('admin.productos.update');
    Route::delete('/admin/productos/{producto}', [App\Http\Controllers\ProductoController::class, 'destroy'])->name('admin.productos.destroy');

    // Rutas para proveedores
    Route::get('/admin/proveedores', [App\Http\Controllers\ProveedorController::class, 'index'])->name('admin.proveedores.index');
    Route::post('/admin/proveedores', [App\Http\Controllers\ProveedorController::class, 'store'])->name('admin.proveedores.store');
    Route::put('/admin/proveedores/{proveedor}', [App\Http\Controllers\ProveedorController::class, 'update'])->name('admin.proveedores.update');
    Route::delete('/admin/proveedores/{proveedor}', [App\Http\Controllers\ProveedorController::class, 'destroy'])->name('admin.proveedores.destroy');

    // Inventario
    Route::get('/admin/inventario', [App\Http\Controllers\InventarioController::class, 'index'])->name('admin.inventario.index');
    Route::get('/admin/inventario/resumen', [App\Http\Controllers\InventarioController::class, 'resumen'])->name('admin.inventario.resumen');
    Route::get('/admin/inventario/existencias', [App\Http\Controllers\InventarioController::class, 'existencias'])->name('admin.inventario.existencias');
    Route::get('/admin/inventario/movimientos', [App\Http\Controllers\InventarioController::class, 'movimientos'])->name('admin.inventario.movimientos');
    Route::get('/admin/inventario/kardex', [App\Http\Controllers\InventarioController::class, 'kardex'])->name('admin.inventario.kardex');
    Route::get('/admin/inventario/vencimientos', [App\Http\Controllers\InventarioController::class, 'vencimientos'])->name('admin.inventario.vencimientos');
    Route::get('/admin/inventario/reportes', [App\Http\Controllers\InventarioController::class, 'reportes'])->name('admin.inventario.reportes');
    Route::get('/admin/inventario/ajustes', [App\Http\Controllers\InventarioController::class, 'ajustes'])->name('admin.inventario.ajustes');
    Route::post('/admin/inventario/ajustes', [App\Http\Controllers\InventarioController::class, 'storeAjuste'])->name('admin.inventario.ajustes.store');
    Route::get('/admin/inventario/traslados', [App\Http\Controllers\InventarioController::class, 'traslados'])->name('admin.inventario.traslados');
    Route::post('/admin/inventario/traslados', [App\Http\Controllers\InventarioController::class, 'storeTraslado'])->name('admin.inventario.traslados.store');

    // Compras
    Route::get('/admin/compras', [App\Http\Controllers\CompraController::class, 'index'])->name('admin.compras.index');
    Route::get('/admin/compras/crear', [App\Http\Controllers\CompraController::class, 'create'])->name('admin.compras.create');
    Route::post('/admin/compras', [App\Http\Controllers\CompraController::class, 'store'])->name('admin.compras.store');
    Route::get('/admin/compras/{compra}', [App\Http\Controllers\CompraController::class, 'show'])->name('admin.compras.show');

    // Lotes
    Route::get('/admin/lotes', [App\Http\Controllers\LoteController::class, 'index'])->name('admin.lotes.index');
    Route::get('/admin/lotes/crear', [App\Http\Controllers\LoteController::class, 'create'])->name('admin.lotes.create');
    Route::post('/admin/lotes', [App\Http\Controllers\LoteController::class, 'store'])->name('admin.lotes.store');

    // Solo administradores pueden eliminar clientes.
    Route::delete('/admin/clientes/{cliente}', [App\Http\Controllers\ClienteController::class, 'destroy'])->name('admin.clientes.destroy');
});

// Clientes: consulta, registro y edición disponibles para vendedores.
Route::middleware(['auth', 'role:SUPER ADMIN|ADMINISTRADOR|VENDEDOR'])->group(function () {
    Route::get('/admin/clientes', [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.clientes.index');
    Route::post('/admin/clientes', [App\Http\Controllers\ClienteController::class, 'store'])->name('admin.clientes.store');
    Route::put('/admin/clientes/{cliente}', [App\Http\Controllers\ClienteController::class, 'update'])->name('admin.clientes.update');
});

// Ventas y caja: módulos operativos del vendedor.
Route::middleware(['auth', 'role:SUPER ADMIN|ADMINISTRADOR|VENDEDOR'])->group(function () {
    Route::get('/admin/cajas', [App\Http\Controllers\CajaController::class, 'index'])->name('admin.cajas.index');
    Route::post('/admin/cajas/abrir', [App\Http\Controllers\CajaController::class, 'open'])->name('admin.cajas.open');
    Route::post('/admin/cajas/movimientos', [App\Http\Controllers\CajaController::class, 'movement'])->name('admin.cajas.movimientos.store');
    Route::put('/admin/cajas/sesiones/{sesion}/cerrar', [App\Http\Controllers\CajaController::class, 'close'])->name('admin.cajas.close');

    Route::get('/admin/ventas', [App\Http\Controllers\VentaController::class, 'index'])->name('admin.ventas.index');
    Route::get('/admin/ventas/crear', [App\Http\Controllers\VentaController::class, 'create'])->name('admin.ventas.create');
    Route::post('/admin/ventas', [App\Http\Controllers\VentaController::class, 'store'])->name('admin.ventas.store');
    Route::get('/admin/ventas/{venta}', [App\Http\Controllers\VentaController::class, 'show'])->name('admin.ventas.show');
});
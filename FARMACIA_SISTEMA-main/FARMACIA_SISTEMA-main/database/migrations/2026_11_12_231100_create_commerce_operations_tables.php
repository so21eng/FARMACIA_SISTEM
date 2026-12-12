<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->decimal('precio_venta', 12, 2)->nullable();
        });

        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('codigo', 80)->unique();
            $table->dateTime('comprada_en');
            $table->decimal('total', 14, 2);
            $table->string('metodo_pago', 20)->default('pendiente');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });

        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('estado', 20)->default('activa');
            $table->timestamps();
        });

        Schema::create('caja_sesiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('abierta_en');
            $table->decimal('monto_inicial', 12, 2)->default(0);
            $table->dateTime('cerrada_en')->nullable();
            $table->decimal('monto_esperado', 12, 2)->nullable();
            $table->decimal('monto_contado', 12, 2)->nullable();
            $table->decimal('diferencia', 12, 2)->nullable();
            $table->string('estado', 20)->default('abierta');
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->index(['caja_id', 'estado']);
        });

        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_sesion_id')->constrained('caja_sesiones')->restrictOnDelete();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->foreignId('ubicacion_fisica_id')->nullable()->constrained('ubicaciones_fisicas')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('codigo', 80)->unique();
            $table->dateTime('vendida_en');
            $table->string('metodo_pago', 20);
            $table->decimal('total', 14, 2);
            $table->string('estado', 20)->default('completada');
            $table->timestamps();
        });

        Schema::table('inventario_movimientos', function (Blueprint $table) {
            $table->foreignId('lote_producto_id')->nullable()->after('producto_id')->constrained('lote_producto')->nullOnDelete();
            $table->foreignId('compra_id')->nullable()->constrained('compras')->nullOnDelete();
            $table->foreignId('venta_id')->nullable()->constrained('ventas')->nullOnDelete();
        });

        Schema::create('compra_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('lote_id')->constrained('lotes')->restrictOnDelete();
            $table->decimal('cantidad', 12, 3);
            $table->decimal('costo_unitario', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });

        Schema::create('venta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('lote_producto_id')->constrained('lote_producto')->restrictOnDelete();
            $table->decimal('cantidad', 12, 3);
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });

        Schema::create('caja_movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_sesion_id')->constrained('caja_sesiones')->cascadeOnDelete();
            $table->foreignId('venta_id')->nullable()->constrained('ventas')->nullOnDelete();
            $table->foreignId('compra_id')->nullable()->constrained('compras')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipo', 20);
            $table->decimal('monto', 12, 2);
            $table->string('metodo_pago', 20)->default('efectivo');
            $table->string('concepto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caja_movimientos');
        Schema::dropIfExists('venta_detalles');
        Schema::table('inventario_movimientos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('lote_producto_id');
            $table->dropConstrainedForeignId('compra_id');
            $table->dropConstrainedForeignId('venta_id');
        });
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('caja_sesiones');
        Schema::dropIfExists('cajas');
        Schema::dropIfExists('compra_detalles');
        Schema::dropIfExists('compras');

        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('precio_venta');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores')->restrictOnDelete();
            $table->string('codigo', 80);
            $table->date('fecha_vencimiento');
            $table->text('descripcion')->nullable();
            $table->timestamps();

            $table->unique(['proveedor_id', 'codigo']);
        });

        Schema::create('lote_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('lotes')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->decimal('cantidad', 12, 3)->default(0);
            $table->decimal('costo_unitario', 12, 2)->nullable();
            $table->timestamps();

            $table->unique(['lote_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lote_producto');
        Schema::dropIfExists('lotes');
    }
};

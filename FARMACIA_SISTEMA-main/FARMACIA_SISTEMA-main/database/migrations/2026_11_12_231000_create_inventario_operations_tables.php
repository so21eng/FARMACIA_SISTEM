<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario_traslados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('ubicacion_origen_id')->nullable()->constrained('ubicaciones_fisicas')->nullOnDelete();
            $table->foreignId('ubicacion_destino_id')->nullable()->constrained('ubicaciones_fisicas')->nullOnDelete();
            $table->decimal('cantidad', 12, 3);
            $table->text('observacion')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['producto_id', 'created_at']);
        });

        Schema::create('inventario_movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('ubicacion_fisica_id')->nullable()->constrained('ubicaciones_fisicas')->nullOnDelete();
            $table->foreignId('traslado_id')->nullable()->constrained('inventario_traslados')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipo', 30);
            $table->decimal('cantidad', 12, 3);
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->index(['producto_id', 'ubicacion_fisica_id', 'created_at'], 'inventario_movimientos_stock_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario_movimientos');
        Schema::dropIfExists('inventario_traslados');
    }
};

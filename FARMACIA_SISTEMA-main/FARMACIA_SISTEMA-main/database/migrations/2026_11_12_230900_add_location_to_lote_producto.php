<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lote_producto', function (Blueprint $table) {
            $table->foreignId('ubicacion_fisica_id')
                ->nullable()
                ->after('producto_id')
                ->constrained('ubicaciones_fisicas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('lote_producto', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ubicacion_fisica_id');
        });
    }
};

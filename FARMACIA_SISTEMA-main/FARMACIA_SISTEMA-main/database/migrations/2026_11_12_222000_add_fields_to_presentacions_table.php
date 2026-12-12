<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presentacions', function (Blueprint $table) {
            $table->string('nombre', 150)->unique();
            $table->string('unidad', 50)->nullable();
            $table->text('descripcion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('presentacions', function (Blueprint $table) {
            $table->dropUnique(['nombre']);
            $table->dropColumn(['nombre', 'unidad', 'descripcion']);
        });
    }
};

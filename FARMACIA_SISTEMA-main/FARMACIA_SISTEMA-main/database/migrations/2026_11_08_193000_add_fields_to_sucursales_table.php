<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sucursales', function (Blueprint $table) {
            if (!Schema::hasColumn('sucursales', 'nombre')) {
                $table->string('nombre', 150);
            }

            if (!Schema::hasColumn('sucursales', 'direccion')) {
                $table->text('direccion');
            }

            if (!Schema::hasColumn('sucursales', 'telefono')) {
                $table->string('telefono', 50)->nullable();
            }

            if (!Schema::hasColumn('sucursales', 'estado')) {
                $table->boolean('estado')->default(true);
            }
        });
    }

    public function down(): void
    {
        $columns = array_filter(
            ['nombre', 'direccion', 'telefono', 'estado'],
            fn (string $column): bool => Schema::hasColumn('sucursales', $column)
        );

        if ($columns !== []) {
            Schema::table('sucursales', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};

<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\FormaFarmaceutica;
use App\Models\Laboratorio;
use App\Models\Presentacion;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = Categoria::query()->orderBy('id')->get();
        $formas = FormaFarmaceutica::query()->orderBy('id')->get();
        $presentaciones = Presentacion::query()->orderBy('id')->get();
        $laboratorios = Laboratorio::query()->orderBy('id')->get();

        if ($categorias->isEmpty() || $formas->isEmpty() || $presentaciones->isEmpty()) {
            throw new RuntimeException('Se requieren categorías, formas farmacéuticas y presentaciones para crear los productos de demostración.');
        }

        for ($number = 1; $number <= 12; $number++) {
            $code = sprintf('DEMO-PROD-%03d', $number);

            Producto::updateOrCreate(
                ['codigo_producto' => $code],
                [
                    'categoria_id' => $categorias[($number - 1) % $categorias->count()]->id,
                    'laboratorio_id' => $laboratorios->isEmpty() ? null : $laboratorios[($number - 1) % $laboratorios->count()]->id,
                    'forma_farmaceutica_id' => $formas[($number - 1) % $formas->count()]->id,
                    'presentacion_id' => $presentaciones[($number - 1) % $presentaciones->count()]->id,
                    'codigo_barra' => sprintf('DEMO-BAR-%06d', $number),
                    'nombre_comercial' => sprintf('Producto de demostración %02d', $number),
                    'nombre_generico' => sprintf('Principio activo de demostración %02d', $number),
                    'concentracion' => sprintf('%d mg', $number * 10),
                    'accion_terapeutica' => 'Registro de muestra para demostración del catálogo.',
                    'unidad_medida' => 'unidad',
                    'usa_receta' => false,
                    'precio_venta' => $number * 10,
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\UbicacionFisica;
use Illuminate\Database\Seeder;
use RuntimeException;

class LoteSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = Proveedor::query()->orderBy('id')->get();
        $productos = Producto::query()->orderBy('id')->get();
        $ubicaciones = UbicacionFisica::query()->orderBy('id')->get();

        if ($proveedores->isEmpty() || $productos->isEmpty() || $ubicaciones->isEmpty()) {
            throw new RuntimeException('Se requieren proveedores, productos y ubicaciones físicas para crear los lotes de demostración.');
        }

        for ($number = 1; $number <= 10; $number++) {
            $proveedor = $proveedores[($number - 1) % $proveedores->count()];
            $lote = Lote::firstOrCreate(
                [
                    'proveedor_id' => $proveedor->id,
                    'codigo' => sprintf('DEMO-LOTE-%03d', $number),
                ],
                [
                    'fecha_vencimiento' => now()->addMonths(6 + $number)->toDateString(),
                    'descripcion' => 'Lote de demostración.',
                ]
            );

            $firstProduct = $productos[($number - 1) % $productos->count()];
            $secondProduct = $productos[$number % $productos->count()];
            $ubicacion = $ubicaciones[($number - 1) % $ubicaciones->count()];
            $lote->productos()->syncWithoutDetaching([
                $firstProduct->id => [
                    'cantidad' => 100,
                    'costo_unitario' => 2.50,
                    'ubicacion_fisica_id' => $ubicacion->id,
                ],
                $secondProduct->id => [
                    'cantidad' => 75,
                    'costo_unitario' => 3.25,
                    'ubicacion_fisica_id' => $ubicacion->id,
                ],
            ]);
        }
    }
}

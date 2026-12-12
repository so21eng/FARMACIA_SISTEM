<?php

namespace Database\Seeders;

use App\Models\Presentacion;
use Illuminate\Database\Seeder;

class PresentacionSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Blíster', '10 unidades', 'Presentación individual en blíster.'],
            ['Caja', '20 unidades', 'Caja de presentación estándar.'],
            ['Frasco', '100 ml', 'Envase con contenido líquido.'],
            ['Tubo', '30 g', 'Envase para productos tópicos.'],
            ['Ampolla', '5 ml', 'Envase de dosis individual.'],
        ] as [$nombre, $unidad, $descripcion]) {
            Presentacion::firstOrCreate(
                ['nombre' => $nombre],
                ['unidad' => $unidad, 'descripcion' => $descripcion]
            );
        }
    }
}

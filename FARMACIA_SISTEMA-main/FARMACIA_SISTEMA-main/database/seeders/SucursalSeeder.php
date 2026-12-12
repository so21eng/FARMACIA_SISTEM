<?php

namespace Database\Seeders;

use App\Models\Sucursal;
use Database\Factories\SucursalFactory;
use Illuminate\Database\Seeder;

class SucursalSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Sucursal Principal',
            'Sucursal Demo 02',
            'Sucursal Demo 03',
            'Sucursal Demo 04',
            'Sucursal Demo 05',
        ] as $nombre) {
            $sucursal = SucursalFactory::new()
                ->state(['nombre' => $nombre])
                ->make();

            Sucursal::firstOrCreate(
                ['nombre' => $sucursal->nombre],
                $sucursal->only(['direccion', 'telefono', 'estado'])
            );
        }
    }
}

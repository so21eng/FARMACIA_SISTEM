<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Distribuidora Demo Norte', 'Proveedor Demo Central', 'Suministros Farmacéuticos Demo'] as $nombre) {
            Proveedor::firstOrCreate(['nombre' => $nombre]);
        }
    }
}

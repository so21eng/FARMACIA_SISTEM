<?php

namespace Database\Seeders;

use App\Models\FormaFarmaceutica;
use Illuminate\Database\Seeder;

class FormaFarmaceuticaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Tableta', 'Cápsula', 'Jarabe', 'Solución', 'Crema', 'Gel', 'Suspensión', 'Gotas'] as $nombre) {
            FormaFarmaceutica::firstOrCreate(['nombre' => $nombre]);
        }
    }
}

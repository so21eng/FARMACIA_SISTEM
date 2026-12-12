<?php

namespace Database\Seeders;

use App\Models\Caja;
use Illuminate\Database\Seeder;

class CajaSeeder extends Seeder
{
    public function run(): void
    {
        Caja::firstOrCreate(
            ['nombre' => 'Caja principal'],
            ['estado' => 'activa']
        );
    }
}

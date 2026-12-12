<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaboratorioSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach ([
            'Bayer',
            'Pfizer',
            'Sanofi',
            'Laboratorios Bagó',
            'Laboratorios Roemmers',
            'Laboratorios Hersil',
        ] as $nombre) {
            DB::table('laboratorios')->insertOrIgnore([
                'nombre' => $nombre,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}

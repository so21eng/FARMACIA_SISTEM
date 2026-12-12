<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Database\Factories\CategoriaFactory;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Analgésicos',
            'Antibióticos',
            'Antiinflamatorios',
            'Antialérgicos',
            'Gastrointestinales',
            'Vitaminas y suplementos',
            'Dermatológicos',
            'Respiratorios',
            'Antihipertensivos',
            'Antidiabéticos',
        ] as $nombre) {
            $categoria = CategoriaFactory::new()
                ->state(['nombre' => $nombre])
                ->make();

            Categoria::firstOrCreate(
                ['nombre' => $categoria->nombre]
            );
        }
    }
}

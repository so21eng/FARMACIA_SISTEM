<?php

namespace Database\Seeders;

use App\Models\Ajuste;
use Illuminate\Database\Seeder;

class AjusteSeeder extends Seeder
{
    public function run(): void
    {
        Ajuste::query()->firstOrCreate([], [
            'nombre' => 'Farmacia Central',
            'descripcion' => 'Farmacia y atención al cliente',
            'direccion' => 'Av. Principal 123',
            'telefono' => '555-1234',
            'email' => 'contacto@farmaciacentral.test',
            'divisa' => 'PEN',
            'logo' => 'ajustes/UME0Y212451DH2KGxe4AFEGhmF2X2vRRHngtbZXf.jpg',
            'web' => 'https://www.farmaciacentral.test',
        ]);
    }
}

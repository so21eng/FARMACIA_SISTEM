<?php

namespace Database\Seeders;

use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use Illuminate\Database\Seeder;
use RuntimeException;

class UbicacionFisicaSeeder extends Seeder
{
    public function run(): void
    {
        $sucursales = Sucursal::query()->orderBy('id')->get();

        if ($sucursales->isEmpty()) {
            throw new RuntimeException('No hay sucursales disponibles para crear las ubicaciones físicas.');
        }

        $ubicaciones = [
            ['Almacén de reservas', 'Área de almacenamiento para productos de reserva.'],
            ['Área de envíos', 'Espacio destinado a preparar y despachar pedidos.'],
            ['Bodega Central', 'Zona con control de temperatura y humedad.'],
            ['Depósito 2', 'Zona de almacenamiento de inventario.'],
            ['Pasillo 1 - Anaquel A', 'Estante para productos de alta rotación.'],
            ['Pasillo 1 - Anaquel B', 'Estante para productos de cuidado personal.'],
            ['Pasillo 2 - Anaquel C', 'Área secundaria para transferencias entre sucursales.'],
            ['Sección Fría', 'Almacenamiento refrigerado para productos que requieren cadena de frío.'],
            ['Stock Auxiliar', 'Reserva para reposición de productos.'],
            ['Zona de Preparación', 'Área para organizar productos antes de su despacho.'],
        ];

        foreach ($ubicaciones as $index => [$nombre, $descripcion]) {
            $sucursal = $sucursales[$index % $sucursales->count()];

            UbicacionFisica::firstOrCreate(
                ['sucursal_id' => $sucursal->id, 'nombre' => $nombre],
                ['descripcion' => $descripcion]
            );
        }
    }
}

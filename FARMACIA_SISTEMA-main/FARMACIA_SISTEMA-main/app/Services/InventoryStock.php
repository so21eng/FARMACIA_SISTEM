<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventoryStock
{
    public function availableAtLot(int $lotProductId, ?int $locationId): float
    {
        $lot = DB::table('lote_producto')->where('id', $lotProductId)->first();
        if (!$lot) {
            return 0;
        }

        $initial = $lot->ubicacion_fisica_id === $locationId ? (float) $lot->cantidad : 0;
        $movements = DB::table('inventario_movimientos')
            ->where('lote_producto_id', $lotProductId)
            ->when(
                $locationId === null,
                fn ($query) => $query->whereNull('ubicacion_fisica_id'),
                fn ($query) => $query->where('ubicacion_fisica_id', $locationId)
            )
            ->selectRaw("COALESCE(SUM(CASE WHEN tipo IN ('ajuste_salida', 'traslado_salida', 'venta_salida') THEN -cantidad ELSE cantidad END), 0) as saldo")
            ->value('saldo');

        return round($initial + (float) $movements, 3);
    }

    public function availableLots(int $productId, ?int $locationId, bool $includeExpired = false, bool $lock = false): Collection
    {
        $query = DB::table('lote_producto')
            ->join('lotes', 'lotes.id', '=', 'lote_producto.lote_id')
            ->where('lote_producto.producto_id', $productId)
            ->orderBy('lotes.fecha_vencimiento')
            ->orderBy('lote_producto.id');

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->get([
            'lote_producto.id as lote_producto_id',
            'lote_producto.lote_id',
            'lote_producto.cantidad as cantidad_inicial',
            'lote_producto.ubicacion_fisica_id as ubicacion_inicial_id',
            'lotes.codigo as lote_codigo',
            'lotes.fecha_vencimiento',
        ])->map(function (object $lot) use ($locationId, $includeExpired) {
            $initial = $lot->ubicacion_inicial_id === $locationId ? (float) $lot->cantidad_inicial : 0;
            $movements = DB::table('inventario_movimientos')
                ->where('lote_producto_id', $lot->lote_producto_id)
                ->when(
                    $locationId === null,
                    fn ($query) => $query->whereNull('ubicacion_fisica_id'),
                    fn ($query) => $query->where('ubicacion_fisica_id', $locationId)
                )
                ->selectRaw("COALESCE(SUM(CASE WHEN tipo IN ('ajuste_salida', 'traslado_salida', 'venta_salida') THEN -cantidad ELSE cantidad END), 0) as saldo")
                ->value('saldo');

            $lot->disponible = round($initial + (float) $movements, 3);

            return $lot;
        })->filter(function (object $lot) use ($includeExpired) {
            return $lot->disponible > 0
                && ($includeExpired || $lot->fecha_vencimiento >= now()->toDateString());
        })->values();
    }

    public function quantity(int $productId, ?int $locationId): float
    {
        return (float) $this->availableLots($productId, $locationId, true)->sum('disponible');
    }

    public function allocate(int $productId, ?int $locationId, float $quantity): ?array
    {
        $remaining = round($quantity, 3);
        $allocations = [];

        foreach ($this->availableLots($productId, $locationId, false, true) as $lot) {
            if ($remaining <= 0) {
                break;
            }

            $allocated = min($remaining, $lot->disponible);
            $allocations[] = [
                'lote_producto_id' => (int) $lot->lote_producto_id,
                'lote_id' => (int) $lot->lote_id,
                'cantidad' => round($allocated, 3),
            ];
            $remaining = round($remaining - $allocated, 3);
        }

        return $remaining > 0 ? null : $allocations;
    }
}

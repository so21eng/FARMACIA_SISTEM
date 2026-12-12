<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventarioMovimiento extends Model
{
    protected $table = 'inventario_movimientos';

    protected $fillable = [
        'producto_id',
        'lote_producto_id',
        'ubicacion_fisica_id',
        'traslado_id',
        'compra_id',
        'venta_id',
        'user_id',
        'tipo',
        'cantidad',
        'observacion',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function ubicacion(): BelongsTo
    {
        return $this->belongsTo(UbicacionFisica::class, 'ubicacion_fisica_id');
    }
}

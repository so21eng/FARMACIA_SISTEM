<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventarioTraslado extends Model
{
    protected $table = 'inventario_traslados';

    protected $fillable = [
        'producto_id',
        'ubicacion_origen_id',
        'ubicacion_destino_id',
        'cantidad',
        'observacion',
        'user_id',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function origen(): BelongsTo
    {
        return $this->belongsTo(UbicacionFisica::class, 'ubicacion_origen_id');
    }

    public function destino(): BelongsTo
    {
        return $this->belongsTo(UbicacionFisica::class, 'ubicacion_destino_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

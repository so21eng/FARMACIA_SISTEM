<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UbicacionFisica extends Model
{
    protected $table = 'ubicaciones_fisicas';

    protected $fillable = [
        'sucursal_id',
        'nombre',
        'descripcion',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class);
    }
}

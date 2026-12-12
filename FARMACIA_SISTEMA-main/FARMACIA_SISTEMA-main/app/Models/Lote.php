<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lote extends Model
{
    protected $fillable = [
        'proveedor_id',
        'codigo',
        'fecha_vencimiento',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_vencimiento' => 'date',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class)
            ->withPivot(['id', 'cantidad', 'costo_unitario', 'ubicacion_fisica_id'])
            ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id',
        'laboratorio_id',
        'forma_farmaceutica_id',
        'presentacion_id',
        'codigo_producto',
        'codigo_barra',
        'nombre_comercial',
        'nombre_generico',
        'concentracion',
        'accion_terapeutica',
        'unidad_medida',
        'usa_receta',
        'imagen',
        'precio_venta',
    ];

    protected function casts(): array
    {
        return [
            'usa_receta' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function laboratorio(): BelongsTo
    {
        return $this->belongsTo(Laboratorio::class);
    }

    public function formaFarmaceutica(): BelongsTo
    {
        return $this->belongsTo(FormaFarmaceutica::class);
    }

    public function presentacion(): BelongsTo
    {
        return $this->belongsTo(Presentacion::class);
    }

    public function lotes(): BelongsToMany
    {
        return $this->belongsToMany(Lote::class)
            ->withPivot(['id', 'cantidad', 'costo_unitario', 'ubicacion_fisica_id'])
            ->withTimestamps();
    }
}

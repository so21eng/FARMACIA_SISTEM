<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'documento',
        'contacto',
        'telefono',
        'email',
        'direccion',
    ];

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class);
    }
}

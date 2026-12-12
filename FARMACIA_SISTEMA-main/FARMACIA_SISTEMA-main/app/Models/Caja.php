<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caja extends Model
{
    protected $fillable = ['nombre', 'estado'];

    public function sesiones(): HasMany
    {
        return $this->hasMany(CajaSesion::class);
    }
}

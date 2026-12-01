<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Precio extends Model
{
    protected $table = 'precios';

    protected $fillable = ['servicio', 'descripcion', 'precio', 'activo', 'orden'];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
        'orden'  => 'integer',
    ];

    /**
     * Scope: solo servicios activos, ordenados.
     */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true)->orderBy('orden')->orderBy('id');
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ClienteBarberia extends Model
{
    public const ESTADO_EN_ESPERA = 'en_espera';
    public const ESTADO_ATENDIDO  = 'atendido';

    protected $table = 'clientes_barberia';

    protected $fillable = [
        'nombre',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'servicio',
        'estado',
        'posicion',
        'atendido_at',
    ];

    protected $casts = [
        'fecha'       => 'date',
        'posicion'    => 'integer',
        'atendido_at' => 'datetime',
    ];

    /**
     * Scope: clientes actualmente dentro de la barbería, ordenados por posición en fila.
     */
    public function scopeEnEspera(Builder $query): Builder
    {
        return $query->where('estado', self::ESTADO_EN_ESPERA)
            ->orderBy('posicion')
            ->orderBy('id');
    }

    /**
     * Scope: clientes ya atendidos con salida registrada, del más reciente al más antiguo.
     */
    public function scopeUltimoAtendido(Builder $query): Builder
    {
        return $query->where('estado', self::ESTADO_ATENDIDO)
            ->whereNotNull('hora_salida')
            ->whereNotNull('atendido_at')
            ->orderByDesc('atendido_at')
            ->orderByDesc('id');
    }

    /**
     * Formatea la hora de entrada en formato legible 12h (ej. "10:15 AM").
     */
    public function getHoraEntradaFormateadaAttribute(): string
    {
        return Carbon::parse($this->hora_entrada)->format('g:i A');
    }

    /**
     * Serializa el registro para respuestas JSON del panel administrativo.
     */
    public function toQueueArray(): array
    {
        return [
            'id'                      => $this->id,
            'posicion'                => $this->posicion,
            'nombre'                  => $this->nombre,
            'fecha'                   => $this->fecha?->toDateString(),
            'hora_entrada'            => $this->hora_entrada,
            'hora_entrada_formateada' => $this->hora_entrada_formateada,
            'servicio'                => $this->servicio,
            'estado'                  => $this->estado,
        ];
    }
}

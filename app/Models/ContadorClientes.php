<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContadorClientes extends Model
{
    protected $table = 'contador_clientes';

    protected $fillable = ['cantidad'];

    // La tabla solo maneja updated_at
    public $timestamps = false;

    protected $casts = [
        'cantidad'   => 'integer',
        'updated_at' => 'datetime',
    ];

    /**
     * Obtiene (o crea) el único registro del contador.
     */
    public static function instancia(): static
    {
        $registro = static::first();

        if (! $registro) {
            $registro = static::create(['cantidad' => 0]);
        }

        return $registro;
    }

    /**
     * Indica si la barbería tiene el día iniciado (abierta).
     */
    public static function estaAbierto(): bool
    {
        return Configuracion::get('barberia_abierta', '1') === '1';
    }

    /**
     * Establece el estado de apertura del día en la base de datos.
     */
    public static function setAbierto(bool $abierto): void
    {
        Configuracion::set('barberia_abierta', $abierto ? '1' : '0');
    }

    /**
     * Sincroniza el contador con el valor real de clientes activos y guarda.
     */
    public function sincronizar(int $cantidad): void
    {
        $this->cantidad   = max(0, $cantidad);
        $this->updated_at = now();
        $this->save();
    }

    /**
     * Incrementa el contador en 1 y guarda.
     */
    public function incrementar(): void
    {
        $this->cantidad += 1;
        $this->updated_at = now();
        $this->save();
    }

    /**
     * Decrementa el contador en 1 (mínimo 0) y guarda.
     */
    public function decrementar(): void
    {
        if ($this->cantidad > 0) {
            $this->cantidad -= 1;
        }
        $this->updated_at = now();
        $this->save();
    }

    /**
     * Resetea el contador a 0 y guarda.
     */
    public function resetear(): void
    {
        $this->cantidad   = 0;
        $this->updated_at = now();
        $this->save();
    }

    /**
     * Devuelve un texto legible del tiempo transcurrido desde la última actualización.
     */
    public function tiempoDesdeActualizacion(): string
    {
        if (! $this->updated_at) {
            return 'nunca';
        }

        $segundos = (int) now()->diffInSeconds($this->updated_at);

        if ($segundos < 60) {
            return "hace {$segundos} " . ($segundos === 1 ? 'segundo' : 'segundos');
        }

        $minutos = (int) now()->diffInMinutes($this->updated_at);
        if ($minutos < 60) {
            return "hace {$minutos} " . ($minutos === 1 ? 'minuto' : 'minutos');
        }

        $horas = (int) now()->diffInHours($this->updated_at);
        return "hace {$horas} " . ($horas === 1 ? 'hora' : 'horas');
    }
}

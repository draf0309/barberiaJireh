<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla clientes_barberia para gestionar la fila de espera
     * y conservar el historial de clientes atendidos.
     */
    public function up(): void
    {
        Schema::create('clientes_barberia', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120);
            $table->date('fecha');
            $table->time('hora_entrada');
            $table->time('hora_salida')->nullable();
            $table->string('servicio', 120)->nullable();
            $table->string('estado', 20)->default('en_espera');
            $table->unsignedInteger('posicion')->nullable();
            $table->timestamp('atendido_at')->nullable();
            $table->timestamps();

            $table->index(['estado', 'posicion'], 'idx_clientes_estado_posicion');
            $table->index(['estado', 'atendido_at'], 'idx_clientes_estado_atendido');
            $table->index('fecha', 'idx_clientes_fecha');
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes_barberia');
    }
};

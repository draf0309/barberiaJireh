<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('precios')) {
            Schema::create('precios', function (Blueprint $table) {
                $table->id();
                $table->string('servicio');
                $table->text('descripcion')->nullable();
                $table->decimal('precio', 10, 2);
                $table->boolean('activo')->default(true);
                $table->integer('orden')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('precios');
    }
};

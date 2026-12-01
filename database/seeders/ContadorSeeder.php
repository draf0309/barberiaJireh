<?php

namespace Database\Seeders;

use App\Models\ContadorClientes;
use Illuminate\Database\Seeder;

class ContadorSeeder extends Seeder
{
    public function run(): void
    {
        // Garantiza que existe exactamente un registro inicializado en 0
        ContadorClientes::truncate();
        ContadorClientes::create(['cantidad' => 0]);
    }
}

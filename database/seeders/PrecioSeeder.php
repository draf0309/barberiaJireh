<?php

namespace Database\Seeders;

use App\Models\Precio;
use Illuminate\Database\Seeder;

class PrecioSeeder extends Seeder
{
    public function run(): void
    {
        Precio::truncate();
        
        $servicios = [
            [
                'servicio'    => 'Corte de Cabello',
                'descripcion' => 'Corte clásico o moderno a tu elección con acabado impecable.',
                'precio'      => 4000.00,
                'activo'      => true,
                'orden'       => 1,
            ],
            [
                'servicio'    => 'Arreglo de Barba',
                'descripcion' => 'Perfilado y arreglo de barba con navaja y estilo profesional.',
                'precio'      => 3000.00,
                'activo'      => true,
                'orden'       => 2,
            ],
            [
                'servicio'    => 'Corte + Barba',
                'descripcion' => 'Combo completo: corte de cabello más arreglo de barba.',
                'precio'      => 6000.00,
                'activo'      => true,
                'orden'       => 3,
            ],
            [
                'servicio'    => 'Afeitado Clásico',
                'descripcion' => 'Afeitado tradicional con toalla caliente y navaja de barbero.',
                'precio'      => 4000.00,
                'activo'      => true,
                'orden'       => 4,
            ],
            [
                'servicio'    => 'Corte de Niño',
                'descripcion' => 'Corte especial para los más pequeños (hasta 12 años).',
                'precio'      => 3500.00,
                'activo'      => true,
                'orden'       => 5,
            ],
            [
                'servicio'    => 'Tinte / Color',
                'descripcion' => 'Aplicación de tinte profesional para cabello o barba.',
                'precio'      => 10000.00,
                'activo'      => true,
                'orden'       => 6,
            ],
        ];

        foreach ($servicios as $servicio) {
            Precio::create($servicio);
        }
    }
}

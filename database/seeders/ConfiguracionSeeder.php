<?php

namespace Database\Seeders;

use App\Models\Configuracion;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        $datos = [
            'nombre'      => 'Barbería Jireh',
            'descripcion' => 'Somos una barbería con más de 10 años de experiencia brindando cortes de cabello y servicios de barba de alta calidad. Nuestro equipo de barberos profesionales está comprometido con tu imagen y satisfacción. Ven y vive la experiencia Jireh.',
            'telefono'    => '+506 8888 8888',
            'direccion'   => 'Siquirres, Siquirres, Limón',
            'mapa_url'    => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31518.368735165977!2d-83.5134!3d10.0964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa14fb6195c6cc7%3A0xc3faeb4d781b21!2sSiquirres%2C%20Limon!5e0!3m2!1sen!2scr!4v1713500000000!5m2!1sen!2scr',
            'horario_lv'  => 'Lunes a Viernes: 8:00 AM – 7:00 PM',
            'horario_sab' => 'Sábado: 8:00 AM – 5:00 PM',
            'horario_dom' => 'Domingo: Cerrado',
        ];

        foreach ($datos as $clave => $valor) {
            Configuracion::set($clave, $valor);
        }
    }
}

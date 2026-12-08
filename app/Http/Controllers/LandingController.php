<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Models\ContadorClientes;
use App\Models\Precio;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Muestra la landing page pública.
     */
    public function index(): View
    {
        // Información de la barbería desde DB
        $config = [
            'nombre'      => Configuracion::get('nombre', 'Barbería Jireh'),
            'descripcion' => Configuracion::get('descripcion', 'Tu barbería de confianza.'),
            'telefono'    => Configuracion::get('telefono', ''),
            'direccion'   => Configuracion::get('direccion', ''),
            'mapa_url'    => Configuracion::get('mapa_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d879.1264437431774!2d-83.50814885228961!3d10.097580772924207!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa733004eee4285%3A0x1850a0d8dc5988a8!2sBarber%C3%ADa%20Jireh!5e0!3m2!1ses!2scr!4v1796752012300!5m2!1ses!2scr'),
            'horario_lv'  => Configuracion::get('horario_lv', '8:00 AM – 7:00 PM'),
            'horario_sab' => Configuracion::get('horario_sab', '8:00 AM – 5:00 PM'),
            'horario_dom' => Configuracion::get('horario_dom', 'Cerrado'),
        ];

        // Servicios activos ordenados
        $precios = Precio::activos()->get();

        // Contador actual sincronizado con la fuente única de verdad (clientes_barberia)
        $contador     = ContadorClientes::instancia();
        $cantidadReal = \App\Models\ClienteBarberia::enEspera()->count();
        if ($contador->cantidad !== $cantidadReal) {
            $contador->sincronizar($cantidadReal);
        }
        $abierto = ContadorClientes::estaAbierto();

        return view('landing', compact('config', 'precios', 'contador', 'abierto'));
    }
}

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
            'mapa_url'    => Configuracion::get('mapa_url', ''),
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

        return view('landing', compact('config', 'precios', 'contador'));
    }
}

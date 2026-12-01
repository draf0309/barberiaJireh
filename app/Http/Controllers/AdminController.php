<?php

namespace App\Http\Controllers;

use App\Models\ClienteBarberia;
use App\Models\ContadorClientes;
use App\Models\Precio;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * GET /admin
     * Muestra el panel de administración del contador y la fila de clientes.
     */
    public function index(): View
    {
        $clientes     = ClienteBarberia::enEspera()->get();
        $contador     = ContadorClientes::instancia();
        $cantidadReal = $clientes->count();

        if ($contador->cantidad !== $cantidadReal) {
            $contador->sincronizar($cantidadReal);
        }

        $puedeVolver = ClienteBarberia::ultimoAtendido()->exists();
        $servicios   = Precio::activos()->pluck('servicio');

        return view('admin.index', compact('contador', 'clientes', 'puedeVolver', 'servicios'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Precio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServicioAdminController extends Controller
{
    /**
     * GET /admin/servicios
     * Muestra el listado completo de servicios registrados y su administración CRUD.
     */
    public function index(): View
    {
        $servicios      = Precio::orderBy('orden')->orderBy('id')->get();
        $siguienteOrden = ((int) Precio::max('orden')) + 1;

        return view('admin.servicios', compact('servicios', 'siguienteOrden'));
    }

    /**
     * POST /admin/servicios
     * Crea un nuevo servicio en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validateServicio($request);

        DB::transaction(function () use ($datos) {
            Precio::create($datos);
        });

        return redirect()
            ->route('admin.servicios.index')
            ->with('success', "Servicio \"{$datos['servicio']}\" creado correctamente.");
    }

    /**
     * PUT /admin/servicios/{precio}
     * Actualiza un servicio existente.
     */
    public function update(Request $request, Precio $precio): RedirectResponse
    {
        $datos = $this->validateServicio($request);

        DB::transaction(function () use ($precio, $datos) {
            $precio->update($datos);
        });

        return redirect()
            ->route('admin.servicios.index')
            ->with('success', "Servicio \"{$datos['servicio']}\" actualizado correctamente.");
    }

    /**
     * DELETE /admin/servicios/{precio}
     * Elimina un servicio registrado.
     */
    public function destroy(Precio $precio): RedirectResponse
    {
        $nombre = $precio->servicio;

        DB::transaction(function () use ($precio) {
            $precio->delete();
        });

        return redirect()
            ->route('admin.servicios.index')
            ->with('success', "Servicio \"{$nombre}\" eliminado correctamente.");
    }

    /**
     * Valida y normaliza los campos de entrada para crear/actualizar un servicio.
     */
    private function validateServicio(Request $request): array
    {
        $validated = $request->validate(
            [
                'servicio'    => ['required', 'string', 'min:2', 'max:120'],
                'descripcion' => ['nullable', 'string', 'max:500'],
                'precio'      => ['required', 'numeric', 'min:0', 'max:9999999.99'],
                'orden'       => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            [
                'servicio.required' => 'El nombre del servicio es obligatorio.',
                'servicio.min'      => 'El nombre del servicio debe tener al menos 2 caracteres.',
                'servicio.max'      => 'El nombre del servicio no puede superar los 120 caracteres.',
                'descripcion.max'   => 'La descripción no puede superar los 500 caracteres.',
                'precio.required'   => 'El precio es obligatorio.',
                'precio.numeric'    => 'El precio debe ser un valor numérico válido.',
                'precio.min'        => 'El precio no puede ser negativo.',
                'orden.integer'     => 'El orden debe ser un número entero.',
                'orden.min'         => 'El orden no puede ser negativo.',
            ]
        );

        $descripcion = trim((string) ($validated['descripcion'] ?? ''));

        return [
            'servicio'    => trim($validated['servicio']),
            'descripcion' => $descripcion !== '' ? $descripcion : null,
            'precio'      => $validated['precio'],
            'orden'       => (int) ($validated['orden'] ?? 0),
            'activo'      => $request->boolean('activo'),
        ];
    }
}

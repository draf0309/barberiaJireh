<?php

namespace App\Http\Controllers;

use App\Models\ClienteBarberia;
use App\Models\ContadorClientes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ContadorController extends Controller
{
    /**
     * GET /api/contador
     * Devuelve el estado actual del contador en JSON (para polling desde landing).
     */
    public function show(): JsonResponse
    {
        $contador     = ContadorClientes::instancia();
        $cantidadReal = ClienteBarberia::enEspera()->count();

        if ($contador->cantidad !== $cantidadReal) {
            $contador->sincronizar($cantidadReal);
        }

        return response()->json([
            'cantidad'   => $cantidadReal,
            'abierto'    => ContadorClientes::estaAbierto(),
            'updated_at' => $contador->updated_at?->toISOString(),
            'hace'       => $contador->tiempoDesdeActualizacion(),
        ]);
    }

    /**
     * GET /admin/estado
     * Devuelve el estado completo del panel administrativo (contador, fila y estado de "Volver").
     */
    public function estado(): JsonResponse
    {
        $contador     = ContadorClientes::instancia();
        $clientes     = ClienteBarberia::enEspera()->get();
        $cantidadReal = $clientes->count();

        if ($contador->cantidad !== $cantidadReal) {
            $contador->sincronizar($cantidadReal);
        }

        return response()->json($this->buildAdminPayload($contador, $clientes));
    }

    /**
     * POST /admin/incrementar
     * Registra la entrada de un nuevo cliente al final de la fila de espera.
     */
    public function incrementar(Request $request): JsonResponse
    {
        if (! ContadorClientes::estaAbierto()) {
            $contador = ContadorClientes::instancia();
            $clientes = ClienteBarberia::enEspera()->get();

            return response()->json(
                array_merge(
                    $this->buildAdminPayload($contador, $clientes),
                    [
                        'success' => false,
                        'message' => 'El día está finalizado. Presiona "Iniciar día" para registrar clientes.',
                    ]
                ),
                422
            );
        }

        $nombreLimpio   = trim((string) $request->input('nombre', ''));
        $servicioLimpio = trim((string) $request->input('servicio', ''));

        $validator = Validator::make(
            [
                'nombre'   => $nombreLimpio,
                'servicio' => $servicioLimpio !== '' ? $servicioLimpio : null,
            ],
            [
                'nombre'   => ['required', 'string', 'min:2', 'max:120'],
                'servicio' => ['nullable', 'string', 'max:120'],
            ],
            [
                'nombre.required' => 'El nombre del cliente es obligatorio.',
                'nombre.min'      => 'El nombre debe tener al menos 2 caracteres.',
                'nombre.max'      => 'El nombre no puede superar los 120 caracteres.',
                'servicio.max'    => 'El servicio no puede superar los 120 caracteres.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $datos = $validator->validated();

        $resultado = DB::transaction(function () use ($datos) {
            $enEspera = ClienteBarberia::enEspera()->lockForUpdate()->get();

            // Protección contra doble clic / envíos duplicados inmediatos
            $duplicadoReciente = $enEspera->first(function (ClienteBarberia $c) use ($datos) {
                return mb_strtolower($c->nombre) === mb_strtolower($datos['nombre'])
                    && $c->created_at !== null
                    && $c->created_at->greaterThanOrEqualTo(now()->subSeconds(3));
            });

            if ($duplicadoReciente) {
                return [
                    'duplicado' => true,
                    'contador'  => ContadorClientes::instancia(),
                    'clientes'  => $enEspera,
                ];
            }

            $ahora           = now();
            $ultimaPosicion  = (int) ($enEspera->max('posicion') ?? 0);

            $cliente = ClienteBarberia::create([
                'nombre'       => $datos['nombre'],
                'fecha'        => $ahora->toDateString(),
                'hora_entrada' => $ahora->format('H:i:s'),
                'hora_salida'  => null,
                'servicio'     => $datos['servicio'],
                'estado'       => ClienteBarberia::ESTADO_EN_ESPERA,
                'posicion'     => $ultimaPosicion + 1,
                'atendido_at'  => null,
            ]);

            $clientesActualizados = ClienteBarberia::enEspera()->get();
            $contador             = ContadorClientes::instancia();
            $contador->sincronizar($clientesActualizados->count());

            return [
                'duplicado' => false,
                'cliente'   => $cliente,
                'contador'  => $contador,
                'clientes'  => $clientesActualizados,
            ];
        });

        if ($resultado['duplicado']) {
            return response()->json(
                array_merge(
                    $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                    [
                        'success' => false,
                        'message' => 'Este cliente ya fue registrado hace unos segundos.',
                    ]
                ),
                409
            );
        }

        return response()->json(
            array_merge(
                $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                [
                    'success' => true,
                    'message' => "Entrada registrada: {$resultado['cliente']->nombre}",
                    'cliente' => $resultado['cliente']->toQueueArray(),
                ]
            ),
            201
        );
    }

    /**
     * POST /admin/decrementar
     * Registra la salida del primer cliente en la fila y avanza a los demás.
     */
    public function decrementar(): JsonResponse
    {
        $resultado = DB::transaction(function () {
            $enEspera = ClienteBarberia::enEspera()->lockForUpdate()->get();

            if ($enEspera->isEmpty()) {
                $contador = ContadorClientes::instancia();
                if ($contador->cantidad !== 0) {
                    $contador->sincronizar(0);
                }

                return [
                    'vacio'    => true,
                    'contador' => $contador,
                    'clientes' => $enEspera,
                ];
            }

            $ahora   = now();
            $primero = $enEspera->first();

            $primero->update([
                'hora_salida' => $ahora->format('H:i:s'),
                'estado'      => ClienteBarberia::ESTADO_ATENDIDO,
                'posicion'    => null,
                'atendido_at' => $ahora,
            ]);

            // Reordenar posiciones de los clientes restantes (el 2do pasa a ser 1ro)
            $restantes = $enEspera->slice(1)->values();
            foreach ($restantes as $indice => $cliente) {
                $nuevaPosicion = $indice + 1;
                if ($cliente->posicion !== $nuevaPosicion) {
                    $cliente->posicion = $nuevaPosicion;
                    $cliente->save();
                }
            }

            $contador = ContadorClientes::instancia();
            $contador->sincronizar($restantes->count());

            return [
                'vacio'    => false,
                'atendido' => $primero,
                'contador' => $contador,
                'clientes' => $restantes,
            ];
        });

        if ($resultado['vacio']) {
            return response()->json(
                array_merge(
                    $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                    [
                        'success' => false,
                        'message' => 'No hay clientes en espera para registrar salida.',
                    ]
                ),
                422
            );
        }

        return response()->json(
            array_merge(
                $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                [
                    'success'  => true,
                    'message'  => "Salida registrada: {$resultado['atendido']->nombre}",
                    'atendido' => $resultado['atendido']->toQueueArray(),
                ]
            )
        );
    }

    /**
     * POST /admin/volver
     * Deshace la última salida registrada, restaurando al cliente en la posición 1.
     */
    public function volver(): JsonResponse
    {
        $resultado = DB::transaction(function () {
            $ultimo = ClienteBarberia::ultimoAtendido()->lockForUpdate()->first();

            if (! $ultimo) {
                $clientes = ClienteBarberia::enEspera()->get();
                $contador = ContadorClientes::instancia();

                return [
                    'sin_salida' => true,
                    'contador'   => $contador,
                    'clientes'   => $clientes,
                ];
            }

            // Desplazar en +1 la posición de todos los clientes activos actuales
            $enEspera = ClienteBarberia::enEspera()->lockForUpdate()->get();
            foreach ($enEspera->reverse() as $cliente) {
                $cliente->posicion = ($cliente->posicion ?? 0) + 1;
                $cliente->save();
            }

            // Restaurar el registro original sin alterar fecha, hora_entrada ni servicio
            $ultimo->update([
                'hora_salida' => null,
                'estado'      => ClienteBarberia::ESTADO_EN_ESPERA,
                'posicion'    => 1,
                'atendido_at' => null,
            ]);

            $clientesActualizados = ClienteBarberia::enEspera()->get();
            $contador             = ContadorClientes::instancia();
            $contador->sincronizar($clientesActualizados->count());

            return [
                'sin_salida' => false,
                'recuperado' => $ultimo->fresh(),
                'contador'   => $contador,
                'clientes'   => $clientesActualizados,
            ];
        });

        if ($resultado['sin_salida']) {
            return response()->json(
                array_merge(
                    $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                    [
                        'success' => false,
                        'message' => 'No hay ninguna salida reciente para deshacer.',
                    ]
                ),
                422
            );
        }

        return response()->json(
            array_merge(
                $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                [
                    'success'    => true,
                    'message'    => "Cliente devuelto al turno #1: {$resultado['recuperado']->nombre}",
                    'recuperado' => $resultado['recuperado']->toQueueArray(),
                ]
            )
        );
    }

    /**
     * POST /admin/resetear
     * Finaliza el día: cierra la fila actual conservando el historial, pone el contador en 0 y marca como cerrado.
     */
    public function resetear(): JsonResponse
    {
        $resultado = DB::transaction(function () {
            $enEspera = ClienteBarberia::enEspera()->lockForUpdate()->get();
            $ahora    = now();

            foreach ($enEspera as $cliente) {
                $cliente->update([
                    'hora_salida' => $ahora->format('H:i:s'),
                    'estado'      => ClienteBarberia::ESTADO_ATENDIDO,
                    'posicion'    => null,
                    'atendido_at' => null,
                ]);
            }

            // Limpiar marcas de deshacer para evitar restauraciones tras un cierre/reset
            ClienteBarberia::where('estado', ClienteBarberia::ESTADO_ATENDIDO)
                ->whereNotNull('atendido_at')
                ->update(['atendido_at' => null]);

            ContadorClientes::setAbierto(false);

            $contador = ContadorClientes::instancia();
            $contador->sincronizar(0);

            return [
                'contador' => $contador,
                'clientes' => collect(),
            ];
        });

        return response()->json(
            array_merge(
                $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                [
                    'success' => true,
                    'message' => 'Día finalizado. La landing ahora muestra "Cerrado".',
                ]
            )
        );
    }

    /**
     * POST /admin/iniciar
     * Inicia el día: habilita la barbería como abierta y sincroniza el contador real.
     */
    public function iniciar(): JsonResponse
    {
        $resultado = DB::transaction(function () {
            ContadorClientes::setAbierto(true);

            $clientes = ClienteBarberia::enEspera()->get();
            $contador = ContadorClientes::instancia();
            $contador->sincronizar($clientes->count());

            return [
                'contador' => $contador,
                'clientes' => $clientes,
            ];
        });

        return response()->json(
            array_merge(
                $this->buildAdminPayload($resultado['contador'], $resultado['clientes']),
                [
                    'success' => true,
                    'message' => 'Día iniciado. Barbería abierta.',
                ]
            )
        );
    }

    /**
     * Construye la carga JSON estándar para las respuestas del panel administrativo.
     */
    private function buildAdminPayload(ContadorClientes $contador, $clientes): array
    {
        return [
            'cantidad'     => $clientes->count(),
            'abierto'      => ContadorClientes::estaAbierto(),
            'updated_at'   => $contador->updated_at?->toISOString(),
            'hace'         => $contador->tiempoDesdeActualizacion(),
            'puede_volver' => ClienteBarberia::ultimoAtendido()->exists(),
            'clientes'     => $clientes->map(fn (ClienteBarberia $c) => $c->toQueueArray())->values()->all(),
        ];
    }
}

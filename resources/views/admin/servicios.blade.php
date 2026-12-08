@extends('layouts.app')

@section('title', 'Servicios — Panel Admin Barbería Jireh')
@section('meta_description', 'Gestión de servicios y precios de Barbería Jireh.')

@section('styles')
    <style>
        /* ========== ADMIN SERVICIOS (MOBILE FIRST) ========== */
        body {
            background: var(--color-dark);
            min-height: 100vh;
        }

        .admin-header {
            background: rgba(13, 13, 13, 0.98);
            border-bottom: 2px solid var(--color-gold);
            padding: 0.75rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(8px);
        }

        .admin-logo {
            font-family: var(--font-display);
            font-size: 1.15rem;
            color: var(--color-gold);
            letter-spacing: .08em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .admin-badge {
            font-size: 0.65rem;
            background: var(--color-gold);
            color: #000;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 50px;
            letter-spacing: .05em;
        }

        .btn-outline-gold {
            background: transparent;
            color: var(--color-gold) !important;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.78rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: 0.45rem 0.85rem;
            border: 1.5px solid var(--color-gold);
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
            white-space: nowrap;
        }

        .btn-outline-gold:hover {
            background: var(--color-gold);
            color: #000 !important;
        }

        .btn-gold-solid {
            background: linear-gradient(135deg, var(--color-gold), #a07c2c);
            color: #000 !important;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.88rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            border: none;
            border-radius: 10px;
            min-height: 46px;
            padding: 0.65rem 1.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
        }

        .btn-gold-solid:hover {
            box-shadow: 0 8px 20px rgba(201, 168, 76, 0.3);
            transform: translateY(-1px);
        }

        /* ========== MAIN CONTAINER ========== */
        .admin-main {
            padding: 1rem 0.75rem 2.5rem;
        }

        .admin-shell {
            width: 100%;
            max-width: 780px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .admin-card {
            background: var(--color-dark-2);
            border: 1px solid rgba(201, 168, 76, 0.28);
            border-radius: 14px;
            padding: 1.25rem 1rem;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.5);
        }

        .page-top {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .section-heading {
            font-family: var(--font-display);
            font-size: 1.35rem;
            color: var(--color-gold);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin: 0;
        }

        .count-pill {
            font-size: 0.75rem;
            background: rgba(201, 168, 76, 0.14);
            color: var(--color-gold);
            border: 1px solid rgba(201, 168, 76, 0.35);
            border-radius: 50px;
            padding: 2px 10px;
            font-weight: 600;
            vertical-align: middle;
        }

        /* ========== LISTADO DE SERVICIOS ========== */
        .servicios-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .servicio-item {
            background: var(--color-dark-3);
            border: 1px solid rgba(201, 168, 76, 0.18);
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            transition: border-color 0.2s;
        }

        .servicio-item:hover {
            border-color: rgba(201, 168, 76, 0.45);
        }

        .servicio-item.is-inactive {
            opacity: 0.65;
        }

        .servicio-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .servicio-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.45rem;
        }

        .servicio-orden {
            background: var(--color-dark-4);
            color: var(--color-gold);
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.8rem;
            border-radius: 6px;
            padding: 2px 8px;
        }

        .servicio-nombre {
            font-family: var(--font-display);
            font-size: 1.1rem;
            color: #fff;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .estado-badge {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-radius: 50px;
            padding: 2px 8px;
        }

        .estado-activo {
            background: rgba(46, 204, 113, 0.16);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.35);
        }

        .estado-inactivo {
            background: rgba(136, 136, 136, 0.16);
            color: var(--color-muted);
            border: 1px solid rgba(136, 136, 136, 0.35);
        }

        .servicio-precio {
            background: linear-gradient(135deg, var(--color-gold), #a07c2c);
            color: #000;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1rem;
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .servicio-desc {
            font-size: 0.86rem;
            color: var(--color-muted);
            margin-top: 0.35rem;
            line-height: 1.45;
        }

        .servicio-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.6rem;
            padding-top: 0.65rem;
            border-top: 1px solid rgba(201, 168, 76, 0.12);
        }

        .btn-action {
            min-height: 42px;
            border-radius: 8px;
            font-family: var(--font-display);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            width: 100%;
        }

        .btn-action:active {
            transform: scale(0.97);
        }

        .btn-edit {
            background: rgba(201, 168, 76, 0.14);
            color: var(--color-gold);
            border: 1px solid rgba(201, 168, 76, 0.4);
        }

        .btn-edit:hover {
            background: rgba(201, 168, 76, 0.25);
        }

        .btn-delete {
            background: rgba(192, 57, 43, 0.16);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.4);
        }

        .btn-delete:hover {
            background: rgba(192, 57, 43, 0.28);
        }

        .empty-state {
            text-align: center;
            padding: 2.25rem 1rem;
            color: var(--color-muted);
            border: 1px dashed rgba(201, 168, 76, 0.22);
            border-radius: 10px;
        }

        .empty-state i {
            font-size: 2rem;
            color: rgba(201, 168, 76, 0.5);
            display: block;
            margin-bottom: 0.5rem;
        }

        /* ========== MODAL DARK GOLD ========== */
        .modal-dark .modal-content {
            background: var(--color-dark-2);
            border: 1px solid rgba(201, 168, 76, 0.4);
            border-radius: 14px;
            color: var(--color-text);
        }

        .modal-dark .modal-header {
            border-bottom: 1px solid rgba(201, 168, 76, 0.2);
        }

        .modal-dark .modal-title {
            font-family: var(--font-display);
            color: var(--color-gold);
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .modal-dark .modal-footer {
            border-top: 1px solid rgba(201, 168, 76, 0.2);
        }

        .admin-input-label {
            font-family: var(--font-display);
            font-size: 0.8rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--color-text);
            margin-bottom: 0.35rem;
            display: block;
        }

        .admin-input {
            width: 100%;
            background: var(--color-dark-3);
            border: 1.5px solid rgba(201, 168, 76, 0.3);
            border-radius: 10px;
            color: #fff;
            padding: 0.7rem 0.9rem;
            font-size: 1rem;
            min-height: 46px;
        }

        .admin-input:focus {
            outline: none;
            border-color: var(--color-gold);
            box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.18);
            background: var(--color-dark-3);
            color: #fff;
        }

        /* ========== TABLET & DESKTOP ENHANCEMENTS ========== */
        @media (min-width: 576px) {
            .admin-main {
                padding: 1.75rem 1.25rem 3rem;
            }

            .admin-card {
                padding: 1.5rem 1.75rem;
            }

            .admin-logo {
                font-size: 1.35rem;
            }

            .page-top {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }

            .servicio-actions {
                display: flex;
                justify-content: flex-end;
            }

            .btn-action {
                width: auto;
                padding: 0 1rem;
            }
        }
    </style>
@endsection

@section('content')

    {{-- HEADER ADMIN --}}
    <header class="admin-header">
        <div class="container d-flex align-items-center justify-content-between gap-2 flex-wrap">
            <div class="admin-logo">
                <i class="bi bi-scissors"></i>
                <span>Barbería Jireh</span>
                <span class="admin-badge">ADMIN</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.index') }}" class="btn-outline-gold">
                    <i class="bi bi-people me-1"></i>Turnos
                </a>
                <a href="{{ route('landing') }}" class="btn-outline-gold">
                    <i class="bi bi-arrow-left me-1"></i>Ver Landing
                </a>
            </div>
        </div>
    </header>

    {{-- MAIN --}}
    <main class="admin-main">
        <div class="admin-shell">

            {{-- ALERTAS FLASH / VALIDACIÓN --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            {{-- CABECERA Y BOTÓN CREAR --}}
            <section class="admin-card">
                <div class="page-top">
                    <div>
                        <h1 class="section-heading">
                            <i class="bi bi-tags-fill me-2"></i>Servicios & Precios
                        </h1>
                        <p class="mb-0 mt-1" style="color:var(--color-muted);font-size:.86rem;">
                            Los servicios activos se muestran en la landing page y como sugerencias al registrar clientes.
                            <span class="count-pill ms-1">{{ $servicios->count() }} registrados</span>
                        </p>
                    </div>

                    <button type="button" id="btn-nuevo-servicio" class="btn-gold-solid">
                        <i class="bi bi-plus-lg"></i>
                        <span>Nuevo servicio</span>
                    </button>
                </div>
            </section>

            {{-- LISTADO DE SERVICIOS --}}
            <section class="admin-card" aria-label="Listado de servicios">
                @if ($servicios->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-tags"></i>
                        <div>No hay servicios registrados todavía.</div>
                    </div>
                @else
                    <div class="servicios-list">
                        @foreach ($servicios as $item)
                            <article class="servicio-item {{ $item->activo ? '' : 'is-inactive' }}">
                                <div class="servicio-top">
                                    <div>
                                        <div class="servicio-title-row">
                                            <span class="servicio-orden">#{{ $item->orden }}</span>
                                            <span class="servicio-nombre">{{ $item->servicio }}</span>
                                            <span class="estado-badge {{ $item->activo ? 'estado-activo' : 'estado-inactivo' }}">
                                                {{ $item->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                        @if ($item->descripcion)
                                            <div class="servicio-desc">{{ $item->descripcion }}</div>
                                        @endif
                                    </div>

                                    <div class="servicio-precio">₡{{ number_format($item->precio, 0) }}</div>
                                </div>

                                <div class="servicio-actions">
                                    <button type="button" class="btn-action btn-edit js-editar-servicio"
                                        data-action="{{ route('admin.servicios.update', $item) }}"
                                        data-servicio="{{ $item->servicio }}"
                                        data-descripcion="{{ $item->descripcion ?? '' }}"
                                        data-precio="{{ $item->precio }}"
                                        data-orden="{{ $item->orden }}"
                                        data-activo="{{ $item->activo ? '1' : '0' }}">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Modificar</span>
                                    </button>

                                    <form method="POST" action="{{ route('admin.servicios.destroy', $item) }}"
                                        class="m-0 js-form-eliminar" data-nombre="{{ $item->servicio }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            <i class="bi bi-trash3"></i>
                                            <span>Eliminar</span>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

        </div>
    </main>

    {{-- MODAL CREAR / MODIFICAR SERVICIO --}}
    <div class="modal fade modal-dark" id="modalServicio" tabindex="-1" aria-labelledby="modalServicioTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="form-servicio" method="POST" action="{{ route('admin.servicios.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="form-servicio-method" value="POST">

                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="modalServicioTitulo">Nuevo servicio</h2>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body d-flex flex-column gap-3">
                        <div>
                            <label for="campo-servicio" class="admin-input-label">
                                Nombre del servicio <span class="text-gold">*</span>
                            </label>
                            <input type="text" id="campo-servicio" name="servicio" class="admin-input"
                                placeholder="Ej. Corte de Cabello" maxlength="120" required>
                        </div>

                        <div class="row g-2">
                            <div class="col-7">
                                <label for="campo-precio" class="admin-input-label">
                                    Precio (₡) <span class="text-gold">*</span>
                                </label>
                                <input type="number" id="campo-precio" name="precio" class="admin-input"
                                    placeholder="4000" step="0.01" min="0" required>
                            </div>
                            <div class="col-5">
                                <label for="campo-orden" class="admin-input-label">Orden</label>
                                <input type="number" id="campo-orden" name="orden" class="admin-input"
                                    value="{{ $siguienteOrden }}" min="0">
                            </div>
                        </div>

                        <div>
                            <label for="campo-descripcion" class="admin-input-label">
                                Descripción <span style="color:var(--color-muted);font-weight:400;">(opcional)</span>
                            </label>
                            <textarea id="campo-descripcion" name="descripcion" class="admin-input" rows="3"
                                maxlength="500" placeholder="Detalle breve del servicio..."></textarea>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="campo-activo"
                                name="activo" value="1" checked>
                            <label class="form-check-label" for="campo-activo">
                                Visible en la landing page (Activo)
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-gold-solid" id="btn-guardar-servicio">
                            <i class="bi bi-check-lg"></i>
                            <span>Guardar</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        (function () {
            'use strict';

            const modalEl     = document.getElementById('modalServicio');
            const modal       = new bootstrap.Modal(modalEl);
            const form        = document.getElementById('form-servicio');
            const methodInput = document.getElementById('form-servicio-method');
            const tituloEl    = document.getElementById('modalServicioTitulo');

            const campoServicio    = document.getElementById('campo-servicio');
            const campoPrecio      = document.getElementById('campo-precio');
            const campoOrden       = document.getElementById('campo-orden');
            const campoDescripcion = document.getElementById('campo-descripcion');
            const campoActivo      = document.getElementById('campo-activo');

            const storeUrl       = @json(route('admin.servicios.store'));
            const siguienteOrden = @json($siguienteOrden);

            document.getElementById('btn-nuevo-servicio').addEventListener('click', function () {
                tituloEl.textContent = 'Nuevo servicio';
                form.action = storeUrl;
                methodInput.value = 'POST';

                campoServicio.value = '';
                campoPrecio.value = '';
                campoOrden.value = siguienteOrden;
                campoDescripcion.value = '';
                campoActivo.checked = true;

                modal.show();
            });

            document.querySelectorAll('.js-editar-servicio').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    tituloEl.textContent = 'Modificar servicio';
                    form.action = btn.dataset.action;
                    methodInput.value = 'PUT';

                    campoServicio.value = btn.dataset.servicio || '';
                    campoPrecio.value = btn.dataset.precio || '';
                    campoOrden.value = btn.dataset.orden || '0';
                    campoDescripcion.value = btn.dataset.descripcion || '';
                    campoActivo.checked = btn.dataset.activo === '1';

                    modal.show();
                });
            });

            document.querySelectorAll('.js-form-eliminar').forEach(function (delForm) {
                delForm.addEventListener('submit', function (e) {
                    const nombre = delForm.dataset.nombre || 'este servicio';
                    if (!confirm(`¿Seguro que deseas eliminar "${nombre}"?`)) {
                        e.preventDefault();
                    }
                });
            });
        }());
    </script>
@endsection

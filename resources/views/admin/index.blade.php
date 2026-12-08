@extends('layouts.app')

@section('title', 'Panel Admin — Barbería Jireh')
@section('meta_description', 'Panel de administración de turnos y clientes en espera de Barbería Jireh.')

@section('styles')
    <style>
        /* ========== ADMIN LAYOUT (MOBILE FIRST) ========== */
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

        /* ========== MAIN CONTAINER ========== */
        .admin-main {
            padding: 1rem 0.75rem 2.5rem;
        }

        .admin-shell {
            width: 100%;
            max-width: 680px;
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

        /* ========== DISPLAY CONTADOR ========== */
        .contador-header {
            text-align: center;
        }

        .contador-kicker {
            color: var(--color-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 0.25rem;
        }

        .admin-contador-num {
            font-family: var(--font-display);
            font-size: clamp(4.2rem, 16vw, 6.5rem);
            font-weight: 700;
            color: var(--color-gold);
            line-height: 1;
            text-shadow: 0 0 60px rgba(201, 168, 76, 0.35);
            transition: transform 0.25s cubic-bezier(.34, 1.56, .64, 1), color 0.25s;
            user-select: none;
        }

        .admin-contador-num.animar {
            transform: scale(1.12);
            color: #fff;
        }

        .admin-contador-label {
            font-family: var(--font-display);
            font-size: 0.85rem;
            letter-spacing: .15em;
            color: var(--color-muted);
            text-transform: uppercase;
            margin-top: 0.2rem;
        }

        .admin-update {
            font-size: 0.76rem;
            color: var(--color-muted);
            margin: 0.5rem 0 0;
        }

        .live-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #2ecc71;
            border-radius: 50%;
            margin-right: 5px;
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { box-shadow: 0 0 0 0 rgba(46, 204, 113, 0.6); }
            50%      { box-shadow: 0 0 0 6px rgba(46, 204, 113, 0); }
        }

        /* ========== BOTONES DE ACCIÓN (SALIDA / VOLVER / RESET) ========== */
        .controles-principales {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-top: 1.25rem;
        }

        .btn-control {
            border: none;
            border-radius: 10px;
            font-family: var(--font-display);
            font-size: 0.95rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            min-height: 50px;
            padding: 0.75rem 0.9rem;
            cursor: pointer;
            transition: transform 0.15s, opacity 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            font-weight: 600;
        }

        .btn-control:active:not(:disabled) {
            transform: scale(0.97);
        }

        .btn-control:disabled {
            opacity: 0.38;
            cursor: not-allowed;
            box-shadow: none !important;
            transform: none !important;
        }

        .btn-decrementar {
            background: linear-gradient(135deg, #c0392b, #922b21);
            color: #fff;
        }

        .btn-decrementar:hover:not(:disabled) {
            box-shadow: 0 8px 20px rgba(192, 57, 43, 0.35);
            transform: translateY(-1px);
        }

        .btn-volver {
            background: linear-gradient(135deg, #d4ac0d, #9a7d0a);
            color: #000;
        }

        .btn-volver:hover:not(:disabled) {
            box-shadow: 0 8px 20px rgba(212, 172, 13, 0.3);
            transform: translateY(-1px);
        }

        .btn-incrementar {
            background: linear-gradient(135deg, #27ae60, #1e8449);
            color: #fff;
            width: 100%;
            min-height: 54px;
            font-size: 1.05rem;
        }

        .btn-incrementar:hover:not(:disabled) {
            box-shadow: 0 8px 22px rgba(39, 174, 96, 0.35);
            transform: translateY(-1px);
        }

        .btn-resetear {
            background: transparent;
            color: var(--color-muted);
            border: 1px solid rgba(201, 168, 76, 0.25) !important;
            min-height: 40px;
            font-size: 0.78rem;
            padding: 0.45rem 0.9rem;
            margin-top: 0.75rem;
            width: 100%;
        }

        .btn-resetear.is-iniciar {
            background: linear-gradient(135deg, rgba(201, 168, 76, 0.2), rgba(201, 168, 76, 0.08));
            color: var(--color-gold);
            border-color: var(--color-gold) !important;
        }

        .day-status-pill {
            display: inline-block;
            font-family: var(--font-display);
            font-size: 0.72rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            border-radius: 50px;
            padding: 2px 10px;
            margin-left: 0.4rem;
            vertical-align: middle;
        }

        .day-status-pill.is-open {
            background: rgba(46, 204, 113, 0.16);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.35);
        }

        .day-status-pill.is-closed {
            background: rgba(231, 76, 60, 0.16);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.35);
        }

        .btn-resetear:hover:not(:disabled) {
            color: var(--color-gold);
            border-color: var(--color-gold) !important;
        }

        /* ========== LISTADO DE CLIENTES EN BARBERÍA ========== */
        .section-heading {
            font-family: var(--font-display);
            font-size: 1.15rem;
            color: var(--color-gold);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .queue-count-pill {
            font-size: 0.75rem;
            background: rgba(201, 168, 76, 0.14);
            color: var(--color-gold);
            border: 1px solid rgba(201, 168, 76, 0.35);
            border-radius: 50px;
            padding: 2px 10px;
            font-weight: 600;
        }

        .queue-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0 0;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .queue-item {
            background: var(--color-dark-3);
            border: 1px solid rgba(201, 168, 76, 0.16);
            border-radius: 10px;
            padding: 0.85rem 0.95rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            transition: border-color 0.2s, background 0.2s;
        }

        .queue-item.is-first {
            border-color: rgba(201, 168, 76, 0.65);
            background: linear-gradient(135deg, rgba(201, 168, 76, 0.1), var(--color-dark-3));
        }

        .queue-item-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
            flex: 1;
        }

        .queue-pos {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--color-dark-4);
            color: var(--color-gold);
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .queue-item.is-first .queue-pos {
            background: var(--color-gold);
            color: #000;
        }

        .queue-info {
            min-width: 0;
            flex: 1;
        }

        .queue-name {
            font-weight: 600;
            color: #fff;
            font-size: 1rem;
            line-height: 1.25;
            word-break: break-word;
        }

        .queue-meta {
            font-size: 0.8rem;
            color: var(--color-muted);
            margin-top: 0.15rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
        }

        .queue-service-badge {
            display: inline-block;
            background: rgba(201, 168, 76, 0.15);
            color: var(--color-gold-lt);
            border: 1px solid rgba(201, 168, 76, 0.3);
            border-radius: 50px;
            padding: 1px 8px;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .queue-next-tag {
            font-family: var(--font-display);
            font-size: 0.68rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.35);
            border-radius: 50px;
            padding: 2px 8px;
            flex-shrink: 0;
        }

        .queue-empty {
            text-align: center;
            padding: 1.75rem 1rem;
            color: var(--color-muted);
            border: 1px dashed rgba(201, 168, 76, 0.22);
            border-radius: 10px;
            margin-top: 1rem;
        }

        .queue-empty i {
            font-size: 1.8rem;
            color: rgba(201, 168, 76, 0.5);
            display: block;
            margin-bottom: 0.4rem;
        }

        /* ========== FORMULARIO DE ENTRADA (SECCIÓN INFERIOR) ========== */
        .entrada-form {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            margin-top: 1rem;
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
            padding: 0.75rem 0.95rem;
            font-size: 1rem; /* >=16px evita zoom automático en iOS */
            min-height: 48px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .admin-input::placeholder {
            color: var(--color-muted);
        }

        .admin-input:focus {
            outline: none;
            border-color: var(--color-gold);
            box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.18);
            background: var(--color-dark-3);
            color: #fff;
        }

        .input-hint {
            font-size: 0.75rem;
            color: var(--color-muted);
            margin-top: 0.25rem;
        }

        /* ========== FEEDBACK TOAST ========== */
        .feedback-toast {
            position: fixed;
            bottom: 1rem;
            left: 1rem;
            right: 1rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            pointer-events: none;
        }

        .feedback-toast .alert {
            width: 100%;
            max-width: 420px;
            pointer-events: auto;
            margin-bottom: 0.5rem;
        }

        /* ========== TABLET & DESKTOP ENHANCEMENTS ========== */
        @media (min-width: 576px) {
            .admin-main {
                padding: 1.75rem 1.25rem 3rem;
            }

            .admin-card {
                padding: 1.75rem 2rem;
            }

            .admin-logo {
                font-size: 1.35rem;
            }

            .feedback-toast {
                left: auto;
                right: 1.5rem;
                bottom: 1.5rem;
                align-items: flex-end;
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
                <a href="{{ route('admin.servicios.index') }}" class="btn-outline-gold">
                    <i class="bi bi-tags me-1"></i>Servicios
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

            {{-- 1. CONTADOR Y CONTROLES DE ATENCIÓN --}}
            <section class="admin-card contador-header" aria-label="Contador de clientes">
                <h1 class="section-title mb-1" style="font-size:1.65rem;">
                    Contador
                    <span id="day-status-pill" class="day-status-pill {{ $abierto ? 'is-open' : 'is-closed' }}">
                        {{ $abierto ? 'Abierto' : 'Cerrado' }}
                    </span>
                </h1>
                <p class="contador-kicker">Clientes actualmente en el local</p>

                <div id="admin-contador-num" class="admin-contador-num">
                    {{ $contador->cantidad }}
                </div>
                <div class="admin-contador-label" id="admin-contador-label">
                    {{ $contador->cantidad === 1 ? 'persona' : 'personas' }}
                </div>
                <p class="admin-update" id="admin-update-text">
                    <span class="live-dot"></span>
                    <span id="admin-tiempo">{{ $contador->tiempoDesdeActualizacion() }}</span>
                </p>

                <div class="controles-principales">
                    <button type="button" id="btn-decrementar" class="btn-control btn-decrementar"
                        {{ $contador->cantidad <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-person-check-fill fs-5"></i>
                        <span>Salida</span>
                    </button>

                    <button type="button" id="btn-volver" class="btn-control btn-volver"
                        {{ $puedeVolver ? '' : 'disabled' }}>
                        <i class="bi bi-arrow-counterclockwise fs-5"></i>
                        <span>Volver</span>
                    </button>
                </div>

                <button type="button" id="btn-resetear" class="btn-control btn-resetear {{ $abierto ? '' : 'is-iniciar' }}">
                    @if ($abierto)
                        <i class="bi bi-moon-stars me-1"></i>
                        <span>Finalizar día</span>
                    @else
                        <i class="bi bi-sun me-1"></i>
                        <span>Iniciar día</span>
                    @endif
                </button>
            </section>

            {{-- 2. REGISTRO DE ENTRADA --}}
            <section class="admin-card" aria-label="Registrar entrada de cliente">
                <h2 class="section-heading">
                    <span><i class="bi bi-person-plus-fill me-2"></i>Registrar entrada</span>
                </h2>

                <form id="form-entrada" class="entrada-form" novalidate>
                    <div>
                        <label for="input-nombre" class="admin-input-label">
                            Nombre del cliente <span class="text-gold">*</span>
                        </label>
                        <input type="text" id="input-nombre" name="nombre" class="admin-input"
                            placeholder="Ej. Carlos" maxlength="120" autocomplete="off" required>
                        <div class="input-hint" id="entrada-hint">
                            {{ $abierto ? 'Ingresa al menos 2 caracteres para habilitar el botón de entrada.' : 'El día está finalizado. Presiona "Iniciar día" para registrar clientes.' }}
                        </div>
                    </div>

                    <div>
                        <label for="input-servicio" class="admin-input-label">
                            Servicio <span style="color:var(--color-muted);font-weight:400;">(opcional)</span>
                        </label>
                        <select id="input-servicio" name="servicio" class="admin-input">
                            @foreach ($servicios as $srv)
                                <option value="{{ $srv->servicio }}"
                                    {{ $srv->servicio === $servicioPorDefecto ? 'selected' : '' }}>
                                    {{ $srv->servicio }}
                                </option>
                            @endforeach
                            <option value="" {{ $servicios->isEmpty() ? 'selected' : '' }}>Sin especificar</option>
                        </select>
                    </div>

                    <button type="submit" id="btn-incrementar" class="btn-control btn-incrementar" disabled>
                        <i class="bi bi-plus-lg fs-4"></i>
                        <span>Entrada</span>
                    </button>
                </form>
            </section>

            {{-- 3. LISTADO DE CLIENTES EN BARBERÍA --}}
            <section class="admin-card" aria-label="Clientes en barbería">
                <div class="section-heading">
                    <span><i class="bi bi-people-fill me-2"></i>Clientes en barbería</span>
                    <span class="queue-count-pill" id="queue-count-pill">
                        {{ $clientes->count() }} en espera
                    </span>
                </div>

                <div id="queue-container">
                    @if ($clientes->isEmpty())
                        <div class="queue-empty" id="queue-empty-state">
                            <i class="bi bi-person-dash"></i>
                            <div>No hay clientes en espera en este momento.</div>
                        </div>
                    @else
                        <ul class="queue-list" id="queue-list">
                            @foreach ($clientes as $cliente)
                                <li class="queue-item {{ $loop->first ? 'is-first' : '' }}">
                                    <div class="queue-item-left">
                                        <span class="queue-pos">{{ $cliente->posicion }}</span>
                                        <div class="queue-info">
                                            <div class="queue-name">{{ $cliente->nombre }}</div>
                                            <div class="queue-meta">
                                                <span><i class="bi bi-clock me-1"></i>{{ $cliente->hora_entrada_formateada }}</span>
                                                @if ($cliente->servicio)
                                                    <span class="queue-service-badge">{{ $cliente->servicio }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @if ($loop->first)
                                        <span class="queue-next-tag">Siguiente</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </section>

        </div>
    </main>

    {{-- Toast container --}}
    <div class="feedback-toast" id="feedback-toast-container"></div>

@endsection

@section('scripts')
    <script>
        /* ================================================================
           PANEL ADMIN — Gestión de Turnos y Clientes en Tiempo Real
        ================================================================ */
        (function () {
            'use strict';

            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const POLL_INTERVAL_MS = 7000;

            const elNum          = document.getElementById('admin-contador-num');
            const elLabel        = document.getElementById('admin-contador-label');
            const elTiempo       = document.getElementById('admin-tiempo');
            const elDayPill      = document.getElementById('day-status-pill');
            const elEntradaHint  = document.getElementById('entrada-hint');
            const elQueuePill    = document.getElementById('queue-count-pill');
            const elQueueWrap    = document.getElementById('queue-container');

            const btnInc         = document.getElementById('btn-incrementar');
            const btnDec         = document.getElementById('btn-decrementar');
            const btnVolver      = document.getElementById('btn-volver');
            const btnReset       = document.getElementById('btn-resetear');

            const formEntrada    = document.getElementById('form-entrada');
            const inputNombre    = document.getElementById('input-nombre');
            const inputServicio  = document.getElementById('input-servicio');

            let solicitudEnCurso   = false;
            let ultimoConteo       = parseInt(elNum.textContent, 10) || 0;
            let puedeVolverActual  = {{ $puedeVolver ? 'true' : 'false' }};
            let abiertoActual      = {{ $abierto ? 'true' : 'false' }};
            const SERVICIO_DEFECTO = @json($servicioPorDefecto);

            function tiempoRelativo(isoString) {
                if (!isoString) return 'recién actualizado';
                const diff = Math.floor((Date.now() - new Date(isoString).getTime()) / 1000);
                if (diff < 5) return 'ahora mismo';
                if (diff < 60) return `hace ${diff} segundo${diff === 1 ? '' : 's'}`;
                const min = Math.floor(diff / 60);
                if (min < 60) return `hace ${min} minuto${min === 1 ? '' : 's'}`;
                const hr = Math.floor(min / 60);
                return `hace ${hr} hora${hr === 1 ? '' : 's'}`;
            }

            function animarNumero() {
                elNum.classList.add('animar');
                setTimeout(() => elNum.classList.remove('animar'), 320);
            }

            function mostrarToast(mensaje, tipo) {
                const container = document.getElementById('feedback-toast-container');
                const toast = document.createElement('div');
                const alertClass = tipo === 'success' ? 'success' : tipo === 'warning' ? 'warning' : 'danger';
                const iconClass = tipo === 'success'
                    ? 'check-circle-fill'
                    : tipo === 'warning' ? 'exclamation-triangle-fill' : 'x-circle-fill';

                toast.className = `alert alert-${alertClass} shadow d-flex align-items-center gap-2`;
                toast.style.cssText = 'border-radius:10px;font-family:var(--font-display);font-size:.88rem;letter-spacing:.04em;';

                const icon = document.createElement('i');
                icon.className = `bi bi-${iconClass}`;
                const text = document.createElement('span');
                text.textContent = mensaje;

                toast.appendChild(icon);
                toast.appendChild(text);
                container.appendChild(toast);

                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity .35s';
                    setTimeout(() => toast.remove(), 350);
                }, 2800);
            }

            function validarBotonEntrada() {
                const nombreValido = inputNombre.value.trim().length >= 2;
                btnInc.disabled = solicitudEnCurso || !abiertoActual || !nombreValido;
            }

            function actualizarEstadoDia(abierto) {
                abiertoActual = Boolean(abierto);

                if (elDayPill) {
                    elDayPill.textContent = abiertoActual ? 'Abierto' : 'Cerrado';
                    elDayPill.className = 'day-status-pill ' + (abiertoActual ? 'is-open' : 'is-closed');
                }

                if (elEntradaHint) {
                    elEntradaHint.textContent = abiertoActual
                        ? 'Ingresa al menos 2 caracteres para habilitar el botón de entrada.'
                        : 'El día está finalizado. Presiona "Iniciar día" para registrar clientes.';
                }

                btnReset.classList.toggle('is-iniciar', !abiertoActual);
                btnReset.innerHTML = abiertoActual
                    ? '<i class="bi bi-moon-stars me-1"></i><span>Finalizar día</span>'
                    : '<i class="bi bi-sun me-1"></i><span>Iniciar día</span>';
            }

            function renderizarListado(clientes) {
                elQueueWrap.innerHTML = '';

                if (!Array.isArray(clientes) || clientes.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'queue-empty';
                    empty.id = 'queue-empty-state';

                    const icon = document.createElement('i');
                    icon.className = 'bi bi-person-dash';
                    const msg = document.createElement('div');
                    msg.textContent = 'No hay clientes en espera en este momento.';

                    empty.appendChild(icon);
                    empty.appendChild(msg);
                    elQueueWrap.appendChild(empty);
                    return;
                }

                const ul = document.createElement('ul');
                ul.className = 'queue-list';
                ul.id = 'queue-list';

                clientes.forEach((cliente, idx) => {
                    const li = document.createElement('li');
                    li.className = 'queue-item' + (idx === 0 ? ' is-first' : '');

                    const left = document.createElement('div');
                    left.className = 'queue-item-left';

                    const pos = document.createElement('span');
                    pos.className = 'queue-pos';
                    pos.textContent = String(cliente.posicion ?? (idx + 1));

                    const info = document.createElement('div');
                    info.className = 'queue-info';

                    const nombre = document.createElement('div');
                    nombre.className = 'queue-name';
                    nombre.textContent = cliente.nombre;

                    const meta = document.createElement('div');
                    meta.className = 'queue-meta';

                    const hora = document.createElement('span');
                    const clock = document.createElement('i');
                    clock.className = 'bi bi-clock me-1';
                    hora.appendChild(clock);
                    hora.appendChild(document.createTextNode(cliente.hora_entrada_formateada || cliente.hora_entrada));
                    meta.appendChild(hora);

                    if (cliente.servicio) {
                        const srv = document.createElement('span');
                        srv.className = 'queue-service-badge';
                        srv.textContent = cliente.servicio;
                        meta.appendChild(srv);
                    }

                    info.appendChild(nombre);
                    info.appendChild(meta);
                    left.appendChild(pos);
                    left.appendChild(info);
                    li.appendChild(left);

                    if (idx === 0) {
                        const tag = document.createElement('span');
                        tag.className = 'queue-next-tag';
                        tag.textContent = 'Siguiente';
                        li.appendChild(tag);
                    }

                    ul.appendChild(li);
                });

                elQueueWrap.appendChild(ul);
            }

            function actualizarDOM(data) {
                const nuevo = parseInt(data.cantidad, 10) || 0;

                if (nuevo !== ultimoConteo) {
                    animarNumero();
                    ultimoConteo = nuevo;
                }

                elNum.textContent = nuevo;
                elLabel.textContent = nuevo === 1 ? 'persona' : 'personas';
                elTiempo.textContent = tiempoRelativo(data.updated_at);
                elQueuePill.textContent = `${nuevo} en espera`;

                if (typeof data.abierto !== 'undefined') {
                    actualizarEstadoDia(data.abierto);
                }

                puedeVolverActual = Boolean(data.puede_volver);
                btnDec.disabled = (nuevo <= 0);
                btnVolver.disabled = !puedeVolverActual;
                validarBotonEntrada();

                renderizarListado(data.clientes || []);
            }

            function setEstadoCargando(cargando) {
                solicitudEnCurso = cargando;
                validarBotonEntrada();
                if (cargando) {
                    btnDec.disabled = true;
                    btnVolver.disabled = true;
                    btnReset.disabled = true;
                } else {
                    btnDec.disabled = (ultimoConteo <= 0);
                    btnVolver.disabled = !puedeVolverActual;
                    btnReset.disabled = false;
                }
            }

            async function enviarAccion(url, payload = {}) {
                if (solicitudEnCurso) return null;
                setEstadoCargando(true);

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json();

                    if (typeof data.cantidad !== 'undefined') {
                        actualizarDOM(data);
                    }

                    if (!res.ok || !data.success) {
                        mostrarToast(data.message || 'No se pudo completar la acción.', res.status === 422 || res.status === 409 ? 'warning' : 'danger');
                        return null;
                    }

                    return data;
                } catch (err) {
                    mostrarToast('Error de conexión. Intenta de nuevo.', 'danger');
                    console.error('[Admin] Error:', err);
                    return null;
                } finally {
                    setEstadoCargando(false);
                }
            }

            async function sincronizarEstado() {
                if (solicitudEnCurso) return;
                try {
                    const res = await fetch('/admin/estado', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    actualizarDOM(data);
                } catch (err) {
                    console.warn('[Admin] Error al sincronizar:', err.message);
                }
            }

            // Registrar entrada
            formEntrada.addEventListener('submit', async function (e) {
                e.preventDefault();
                const nombre = inputNombre.value.trim();
                const servicio = inputServicio.value.trim();

                if (nombre.length < 2) {
                    mostrarToast('Ingresa el nombre del cliente (mínimo 2 caracteres).', 'warning');
                    inputNombre.focus();
                    return;
                }

                const data = await enviarAccion('/admin/incrementar', {
                    nombre: nombre,
                    servicio: servicio !== '' ? servicio : null,
                });

                if (data) {
                    inputNombre.value = '';
                    inputServicio.value = SERVICIO_DEFECTO;
                    validarBotonEntrada();
                    mostrarToast(data.message || 'Cliente registrado.', 'success');
                }
            });

            // Registrar salida (atiende al primero de la lista)
            btnDec.addEventListener('click', async function () {
                const data = await enviarAccion('/admin/decrementar');
                if (data) {
                    mostrarToast(data.message || 'Salida registrada.', 'success');
                }
            });

            // Deshacer última salida ("Volver")
            btnVolver.addEventListener('click', async function () {
                const data = await enviarAccion('/admin/volver');
                if (data) {
                    mostrarToast(data.message || 'Cliente devuelto a la fila.', 'success');
                }
            });

            // Finalizar día / Iniciar día (toggle)
            btnReset.addEventListener('click', async function () {
                if (abiertoActual) {
                    if (!confirm('¿Seguro que deseas finalizar el día? La fila pasará a 0 y la landing mostrará "Cerrado".')) {
                        return;
                    }
                    const data = await enviarAccion('/admin/resetear');
                    if (data) {
                        mostrarToast(data.message || 'Día finalizado.', 'success');
                    }
                } else {
                    const data = await enviarAccion('/admin/iniciar');
                    if (data) {
                        mostrarToast(data.message || 'Día iniciado. Barbería abierta.', 'success');
                    }
                }
            });

            inputNombre.addEventListener('input', validarBotonEntrada);

            // Inicializar estado
            validarBotonEntrada();
            setInterval(sincronizarEstado, POLL_INTERVAL_MS);
        }());
    </script>
@endsection

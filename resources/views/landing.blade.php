@extends('layouts.app')

@section('title', ($config['nombre'] ?? 'Barbería Jireh') . ' — Tu Barbería de Confianza')
@section('meta_description', 'Barbería Jireh — Cortes de cabello y barba profesional. Servicios de calidad, precios accesibles. ¡Visítanos!')

@section('styles')
<style>
/* ========== NAVBAR ========== */
.navbar-jireh {
    background: rgba(13,13,13,0.97);
    border-bottom: 1px solid var(--color-gold);
    padding: 1rem 0;
    position: sticky;
    top: 0;
    z-index: 1000;
}
.navbar-brand-jireh {
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--color-gold) !important;
    letter-spacing: .1em;
    text-transform: uppercase;
}
.navbar-jireh .nav-link {
    color: var(--color-text) !important;
    font-family: var(--font-display);
    font-size: 0.85rem;
    letter-spacing: .06em;
    text-transform: uppercase;
    padding: 0.5rem 1rem !important;
    transition: color 0.25s;
}
.navbar-jireh .nav-link:hover,
.navbar-jireh .nav-link.active { color: var(--color-gold) !important; }

/* ========== HERO ========== */
.hero-section {
    min-height: 100vh;
    background:
        linear-gradient(180deg, rgba(0,0,0,0.72) 0%, rgba(0,0,0,0.55) 60%, rgba(13,13,13,1) 100%),
        url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?w=1920&q=80') center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 6rem 1rem 4rem;
}
.hero-tagline {
    font-family: var(--font-display);
    font-size: clamp(2.8rem, 8vw, 6rem);
    font-weight: 700;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: .08em;
    line-height: 1.05;
    text-shadow: 0 4px 30px rgba(0,0,0,0.8);
}
.hero-tagline span { color: var(--color-gold); }
.hero-subtitle {
    font-size: 1.15rem;
    color: rgba(255,255,255,0.78);
    max-width: 560px;
    margin: 1.2rem auto 2rem;
    font-weight: 300;
}
.btn-gold {
    background: var(--color-gold);
    color: #000 !important;
    font-family: var(--font-display);
    font-weight: 600;
    font-size: 0.9rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 0.75rem 2rem;
    border: 2px solid var(--color-gold);
    border-radius: 3px;
    transition: background 0.25s, color 0.25s, transform 0.15s;
}
.btn-gold:hover {
    background: transparent;
    color: var(--color-gold) !important;
    transform: translateY(-2px);
}
.btn-outline-gold {
    background: transparent;
    color: var(--color-gold) !important;
    font-family: var(--font-display);
    font-weight: 600;
    font-size: 0.9rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 0.75rem 2rem;
    border: 2px solid var(--color-gold);
    border-radius: 3px;
    transition: background 0.25s, color 0.25s, transform 0.15s;
}
.btn-outline-gold:hover {
    background: var(--color-gold);
    color: #000 !important;
    transform: translateY(-2px);
}

/* ========== SECCIONES ========== */
.section-pad { padding: 5rem 0; }
.section-pad-sm { padding: 3.5rem 0; }

/* ========== INFO ========== */
.info-card {
    background: var(--color-dark-3);
    border: 1px solid rgba(201,168,76,0.2);
    border-radius: 8px;
    padding: 2rem;
    height: 100%;
    transition: border-color 0.3s, transform 0.3s;
}
.info-card:hover {
    border-color: var(--color-gold);
    transform: translateY(-4px);
}
.info-icon {
    font-size: 2.2rem;
    color: var(--color-gold);
    margin-bottom: 1rem;
    display: block;
}

/* ========== PRECIOS ========== */
.precio-card {
    background: var(--color-dark-3);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 8px;
    padding: 1.75rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: border-color 0.3s, background 0.3s, transform 0.25s;
    margin-bottom: 1rem;
}
.precio-card:hover {
    border-color: var(--color-gold);
    background: var(--color-dark-4);
    transform: translateX(6px);
}
.precio-card .servicio-nombre {
    font-family: var(--font-display);
    font-size: 1.1rem;
    color: #fff;
    letter-spacing: .04em;
}
.precio-card .servicio-desc {
    font-size: 0.82rem;
    color: var(--color-muted);
    margin-top: 0.2rem;
}
.precio-badge {
    background: linear-gradient(135deg, var(--color-gold), #a07c2c);
    color: #000;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 1.1rem;
    padding: 0.45rem 1.1rem;
    border-radius: 50px;
    white-space: nowrap;
    flex-shrink: 0;
    margin-left: 1rem;
}

/* ========== HORARIOS ========== */
.horario-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 0.5rem;
}
.horario-table tr td {
    padding: 1rem 1.5rem;
    background: var(--color-dark-3);
    border: 1px solid rgba(201,168,76,0.12);
}
.horario-table tr td:first-child {
    font-family: var(--font-display);
    font-weight: 600;
    color: var(--color-gold);
    letter-spacing: .04em;
    border-radius: 6px 0 0 6px;
    width: 40%;
}
.horario-table tr td:last-child {
    border-radius: 0 6px 6px 0;
    color: var(--color-text);
}
.horario-table tr:last-child td {
    color: #e74c3c;
}
.horario-table tr:last-child td:first-child { color: #e74c3c; }

/* ========== CONTADOR ========== */
.contador-section {
    background: linear-gradient(135deg, var(--color-dark-2), var(--color-dark-3));
    border-top: 1px solid rgba(201,168,76,0.2);
    border-bottom: 1px solid rgba(201,168,76,0.2);
}
.contador-display {
    font-family: var(--font-display);
    font-size: clamp(5rem, 15vw, 10rem);
    font-weight: 700;
    color: var(--color-gold);
    line-height: 1;
    text-shadow: 0 0 60px rgba(201,168,76,0.35);
    transition: transform 0.3s ease, color 0.3s ease;
}
.contador-display.animar {
    transform: scale(1.12);
    color: var(--color-gold-lt);
}
.contador-label {
    font-family: var(--font-display);
    font-size: 1.3rem;
    letter-spacing: .08em;
    color: rgba(255,255,255,0.75);
    text-transform: uppercase;
    margin-top: 0.5rem;
}
.contador-update {
    font-size: 0.85rem;
    color: var(--color-muted);
    margin-top: 0.75rem;
}
.live-dot {
    display: inline-block;
    width: 9px; height: 9px;
    background: #2ecc71;
    border-radius: 50%;
    margin-right: 6px;
    animation: pulse-dot 2s infinite;
}
@keyframes pulse-dot {
    0%,100% { box-shadow: 0 0 0 0 rgba(46,204,113,0.6); }
    50%      { box-shadow: 0 0 0 6px rgba(46,204,113,0); }
}

/* ========== MAPA ========== */
.mapa-wrapper {
    border: 2px solid rgba(201,168,76,0.3);
    border-radius: 10px;
    overflow: hidden;
}

/* ========== FOOTER ========== */
.footer-jireh {
    background: var(--color-dark-2);
    border-top: 1px solid rgba(201,168,76,0.25);
    padding: 2.5rem 0 1.5rem;
}
.footer-brand {
    font-family: var(--font-display);
    font-size: 1.5rem;
    color: var(--color-gold);
    letter-spacing: .1em;
}
.footer-copy {
    font-size: 0.8rem;
    color: var(--color-muted);
    margin-top: 0.5rem;
}
.footer-social a {
    color: var(--color-muted);
    font-size: 1.4rem;
    margin-left: 1rem;
    transition: color 0.25s;
}
.footer-social a:hover { color: var(--color-gold); }

/* ========== SCROLL-REVEAL ========== */
.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.reveal.visible {
    opacity: 1;
    transform: none;
}
</style>
@endsection

@section('content')

{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-jireh navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand-jireh" href="#inicio">
            <i class="bi bi-scissors me-2"></i>{{ $config['nombre'] }}
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-label="Menú">
            <i class="bi bi-list fs-2 text-gold"></i>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarMain">
            <ul class="navbar-nav gap-1 mt-3 mt-lg-0">
                <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="#horarios">Horarios</a></li>
                <li class="nav-item"><a class="nav-link" href="#clientes">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="#ubicacion">Ubicación</a></li>
            </ul>
        </div>
    </div>
</nav>

{{-- ===== HERO ===== --}}
<section id="inicio" class="hero-section">
    <div>
        <p class="text-gold mb-2" style="font-family:var(--font-display);letter-spacing:.2em;font-size:.9rem;">— BIENVENIDO A —</p>
        <h1 class="hero-tagline">
            Barbería<br><span>{{ $config['nombre'] }}</span>
        </h1>
        <p class="hero-subtitle">{{ $config['descripcion'] }}</p>
        <div class="d-flex justify-content-center align-items-center mt-4 px-3">
            <a href="#servicios" class="btn-gold w-100" style="max-width: 260px;">Ver Servicios</a>
        </div>
    </div>
</section>

{{-- ===== NOSOTROS ===== --}}
<section id="nosotros" class="section-pad bg-dark-2">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-title">Nosotros</span>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="info-card text-center">
                    <i class="bi bi-scissors info-icon"></i>
                    <h3 class="fs-5 text-gold mb-2">Expertos en el Arte</h3>
                    <p class="mb-0" style="color:var(--color-muted);font-size:.9rem;">Contamos con barberos profesionales especializados en cortes clásicos y modernos.</p>
                </div>
            </div>
            <div class="col-md-4 reveal" style="transition-delay:.1s">
                <div class="info-card text-center">
                    <i class="bi bi-award info-icon"></i>
                    <h3 class="fs-5 text-gold mb-2">Calidad Premium</h3>
                    <p class="mb-0" style="color:var(--color-muted);font-size:.9rem;">Usamos productos de primera calidad para garantizar el mejor resultado en cada visita.</p>
                </div>
            </div>
            <div class="col-md-4 reveal" style="transition-delay:.2s">
                <div class="info-card text-center">
                    <i class="bi bi-people info-icon"></i>
                    <h3 class="fs-5 text-gold mb-2">Más de 10 Años</h3>
                    <p class="mb-0" style="color:var(--color-muted);font-size:.9rem;">Años de experiencia nos respaldan. Miles de clientes satisfechos son nuestra mejor carta de presentación.</p>
                </div>
            </div>
        </div>

        <hr class="divider-gold">

        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <h2 class="section-title mb-4">Nuestra Historia</h2>
                <p style="color:var(--color-muted);">{{ $config['descripcion'] }}</p>
                <div class="row g-3 mt-3">
                    <div class="col-6">
                        <div class="info-card text-center py-3">
                            <div style="font-family:var(--font-display);font-size:2rem;color:var(--color-gold);">+10</div>
                            <small style="color:var(--color-muted);">Años de experiencia</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-card text-center py-3">
                            <div style="font-family:var(--font-display);font-size:2rem;color:var(--color-gold);">+5K</div>
                            <small style="color:var(--color-muted);">Clientes atendidos</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal" style="transition-delay:.15s">
                <div class="row g-3">
                    @if($config['telefono'])
                    <div class="col-12">
                        <div class="info-card d-flex align-items-center gap-3 py-3">
                            <i class="bi bi-telephone-fill text-gold fs-4 flex-shrink-0"></i>
                            <div>
                                <div style="font-size:.75rem;color:var(--color-muted);text-transform:uppercase;letter-spacing:.05em;">Teléfono</div>
                                <div>{{ $config['telefono'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if($config['direccion'])
                    <div class="col-12">
                        <div class="info-card d-flex align-items-center gap-3 py-3">
                            <i class="bi bi-geo-alt-fill text-gold fs-4 flex-shrink-0"></i>
                            <div>
                                <div style="font-size:.75rem;color:var(--color-muted);text-transform:uppercase;letter-spacing:.05em;">Dirección</div>
                                <div>{{ $config['direccion'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== SERVICIOS / PRECIOS ===== --}}
<section id="servicios" class="section-pad">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-title">Servicios & Precios</span>
            <p class="mt-3" style="color:var(--color-muted);">Todos nuestros precios incluyen producto de acabado.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @forelse($precios as $precio)
                <div class="precio-card reveal" style="transition-delay:{{ $loop->index * 0.07 }}s">
                    <div>
                        <div class="servicio-nombre">{{ $precio->servicio }}</div>
                        @if($precio->descripcion)
                        <div class="servicio-desc">{{ $precio->descripcion }}</div>
                        @endif
                    </div>
                    <div class="precio-badge">₡{{ number_format($precio->precio, 0) }}</div>
                </div>
                @empty
                <p class="text-center" style="color:var(--color-muted);">Próximamente lista de servicios.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- ===== HORARIOS ===== --}}
<section id="horarios" class="section-pad bg-dark-2">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-title">Horarios de Atención</span>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6 reveal">
                <table class="horario-table">
                    <tbody>
                        <tr>
                            <td><i class="bi bi-clock me-2"></i>Lunes – Viernes</td>
                            <td>{{ $config['horario_lv'] }}</td>
                        </tr>
                        <tr>
                            <td><i class="bi bi-clock me-2"></i>Sábado</td>
                            <td>{{ $config['horario_sab'] }}</td>
                        </tr>
                        <tr>
                            <td><i class="bi bi-x-circle me-2"></i>Domingo</td>
                            <td>{{ $config['horario_dom'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- ===== CONTADOR DE CLIENTES ===== --}}
<section id="clientes" class="contador-section section-pad">
    <div class="container text-center">
        <div class="reveal">
            <span class="section-title">Clientes en Barbería</span>
            <p id="contador-subtitulo" class="mt-3 mb-4" style="color:var(--color-muted);">
                {{ $abierto ? 'Número de personas actualmente en el local.' : 'Estado actual de la barbería.' }}
            </p>
        </div>

        <div id="contador-abierto-wrap" class="{{ $abierto ? '' : 'd-none' }}">
            <div id="contador-numero" class="contador-display reveal" style="transition-delay:.1s">
                {{ $contador->cantidad }}
            </div>

            <div class="contador-label reveal" style="transition-delay:.2s">
                @if($contador->cantidad === 1)
                    persona en el local
                @else
                    personas en el local
                @endif
            </div>

            <p class="contador-update reveal" style="transition-delay:.3s" id="contador-update-text">
                <span class="live-dot"></span>
                <span id="update-tiempo">Última actualización: {{ $contador->tiempoDesdeActualizacion() }}</span>
            </p>
        </div>

        <div id="contador-cerrado-wrap" class="{{ $abierto ? 'd-none' : '' }}">
            <div class="contador-display" style="font-size:clamp(3.2rem, 12vw, 6.5rem);color:#e74c3c;text-shadow:0 0 40px rgba(231,76,60,0.3);">
                Cerrado
            </div>
            <div class="contador-label" style="color:rgba(255,255,255,0.75);">
                Te esperamos en nuestro próximo horario de atención
            </div>
        </div>
    </div>
</section>

{{-- ===== UBICACIÓN ===== --}}
<section id="ubicacion" class="section-pad">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-title">Ubicación</span>
            @if($config['direccion'])
            <p class="mt-3" style="color:var(--color-muted);">
                <i class="bi bi-geo-alt text-gold me-1"></i>{{ $config['direccion'] }}
            </p>
            @endif
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10 reveal">
                <div class="mapa-wrapper">
                    @if($config['mapa_url'])
                    <iframe
                        src="{{ $config['mapa_url'] }}"
                        width="100%"
                        height="420"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        title="Ubicación Barbería Jireh">
                    </iframe>
                    @else
                    <div class="bg-dark-3 text-center py-5" style="border-radius:8px;">
                        <i class="bi bi-geo-alt fs-1 text-gold"></i>
                        <p class="mt-2" style="color:var(--color-muted);">Configura el URL del mapa en el panel admin.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer class="footer-jireh">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="footer-brand">
                    <i class="bi bi-scissors me-2"></i>{{ $config['nombre'] }}
                </div>
                <p class="footer-copy mt-1">
                    &copy; {{ date('Y') }} Barbería Jireh. Todos los derechos reservados.
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="footer-social">
                    <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
                @if($config['telefono'])
                <p class="footer-copy mt-2">
                    <i class="bi bi-telephone me-1"></i>{{ $config['telefono'] }}
                </p>
                @endif
            </div>
        </div>
    </div>
</footer>

@endsection

@section('scripts')
<script>
/* ================================================================
   AJAX POLLING — Contador de Clientes en Tiempo Real
   Intervalo: 7 segundos
================================================================ */
(function () {
    'use strict';

    const POLL_INTERVAL_MS  = 7000;   // 7 segundos
    const API_URL           = '/api/contador';

    const elNumero          = document.getElementById('contador-numero');
    const elTiempo          = document.getElementById('update-tiempo');
    const elLabel           = elNumero ? elNumero.nextElementSibling : null;
    const elAbiertoWrap     = document.getElementById('contador-abierto-wrap');
    const elCerradoWrap     = document.getElementById('contador-cerrado-wrap');
    const elSubtitulo       = document.getElementById('contador-subtitulo');

    let valorActual = {{ $contador->cantidad }};

    /**
     * Formatea en español el tiempo transcurrido desde una fecha ISO.
     */
    function tiempoRelativo(isoString) {
        if (!isoString) return 'sin datos';
        const diff = Math.floor((Date.now() - new Date(isoString).getTime()) / 1000);
        if (diff < 5)   return 'ahora mismo';
        if (diff < 60)  return `hace ${diff} segundo${diff === 1 ? '' : 's'}`;
        const min = Math.floor(diff / 60);
        if (min < 60)   return `hace ${min} minuto${min === 1 ? '' : 's'}`;
        const hr = Math.floor(min / 60);
        return `hace ${hr} hora${hr === 1 ? '' : 's'}`;
    }

    /**
     * Anima el contador cuando cambia el valor.
     */
    function animarContador() {
        if (!elNumero) return;
        elNumero.classList.add('animar');
        setTimeout(() => elNumero.classList.remove('animar'), 400);
    }

    /**
     * Actualiza el DOM con la respuesta del servidor.
     */
    function actualizarDOM(data) {
        if (!elNumero) return;

        const estaAbierto = data.abierto !== false;

        if (elAbiertoWrap && elCerradoWrap) {
            elAbiertoWrap.classList.toggle('d-none', !estaAbierto);
            elCerradoWrap.classList.toggle('d-none', estaAbierto);
        }

        if (elSubtitulo) {
            elSubtitulo.textContent = estaAbierto
                ? 'Número de personas actualmente en el local.'
                : 'Estado actual de la barbería.';
        }

        if (!estaAbierto) {
            return;
        }

        const nuevo = parseInt(data.cantidad, 10);

        if (nuevo !== valorActual) {
            animarContador();
            valorActual = nuevo;
        }

        elNumero.textContent = nuevo;

        if (elLabel) {
            elLabel.textContent = nuevo === 1 ? 'persona en el local' : 'personas en el local';
        }

        if (elTiempo) {
            elTiempo.textContent = 'Última actualización: ' + tiempoRelativo(data.updated_at);
        }
    }

    /**
     * Realiza el fetch al endpoint API.
     */
    function fetchContador() {
        fetch(API_URL, {
            method: 'GET',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function (data) {
            actualizarDOM(data);
        })
        .catch(function (err) {
            console.warn('[Jireh] Error al obtener contador:', err.message);
        });
    }

    // Iniciar polling
    if (elNumero) {
        setInterval(fetchContador, POLL_INTERVAL_MS);
        // Primera llamada inmediata tras 1s para sincronizar
        setTimeout(fetchContador, 1000);
    }


    /* ================================================================
       SCROLL REVEAL — Animaciones al hacer scroll
    ================================================================ */
    const revealEls = document.querySelectorAll('.reveal');

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.12 });

    revealEls.forEach(function (el) { observer.observe(el); });

    /* ================================================================
       SMOOTH SCROLL para anclas
    ================================================================ */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

}());
</script>
@endsection

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Barbería Jireh — Cortes de cabello y barba profesional. Calidad y estilo en cada visita.')">
    <title>@yield('title', 'Barbería Jireh')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @yield('styles')

    <style>
        :root {
            --color-gold:    #C9A84C;
            --color-gold-lt: #E8C96D;
            --color-dark:    #0D0D0D;
            --color-dark-2:  #161616;
            --color-dark-3:  #1F1F1F;
            --color-dark-4:  #2A2A2A;
            --color-text:    #E0E0E0;
            --color-muted:   #888;
            --font-display:  'Oswald', sans-serif;
            --font-body:     'Open Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            background-color: var(--color-dark);
            color: var(--color-text);
            font-family: var(--font-body);
            font-size: 1rem;
            line-height: 1.7;
        }

        h1, h2, h3, h4, h5 {
            font-family: var(--font-display);
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        a { color: var(--color-gold); text-decoration: none; }
        a:hover { color: var(--color-gold-lt); }

        .text-gold  { color: var(--color-gold) !important; }
        .bg-dark-2  { background-color: var(--color-dark-2) !important; }
        .bg-dark-3  { background-color: var(--color-dark-3) !important; }
        .bg-dark-4  { background-color: var(--color-dark-4) !important; }

        .section-title {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-gold);
            text-transform: uppercase;
            letter-spacing: .08em;
            position: relative;
            display: inline-block;
            margin-bottom: 0.5rem;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 50%;
            height: 2px;
            background: var(--color-gold);
            margin-top: 8px;
        }

        .divider-gold {
            border: none;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--color-gold), transparent);
            margin: 3rem 0;
        }
    </style>
</head>
<body>

    @yield('content')

    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>

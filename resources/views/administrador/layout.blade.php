<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Panel Administrador | SunGo')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #172b25;
            --muted: #62716b;
            --green: #28734f;
            --green-dark: #19543a;
            --line: #e0e7e2;
            --surface: #ffffff;
            --page: #f4f7f3;
            --panel-background: rgba(10, 20, 28, 0.42);
        }

        * {
            box-sizing: border-box;
        }

        body {
            position: relative;
            isolation: isolate;
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--ink);

            background: linear-gradient(180deg,
                rgba(117, 198, 255, 0.96) 0%,
                rgba(244, 195, 92, 0.9) 28%,
                rgba(168, 126, 255, 0.72) 55%,
                rgba(19, 32, 89, 0.96) 78%,
                rgba(5, 15, 36, 1) 100%);
        }

        /* =================================
           FONDO DE CIELO
        ================================= */

        .sky-effects {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .sky-clouds {
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1499346030926-9a72daac6c63?auto=format&fit=crop&w=1920&q=85') center 45% / cover no-repeat;
            opacity: 0.36;
            mix-blend-mode: soft-light;
        }

        .sky-stars {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(2px 2px at 8% 18%, #fff 48%, transparent 58%),
                radial-gradient(1.5px 1.5px at 18% 42%, #fff 48%, transparent 58%),
                radial-gradient(2px 2px at 27% 12%, #fff 48%, transparent 58%),
                radial-gradient(1.5px 1.5px at 39% 30%, #fff 48%, transparent 58%),
                radial-gradient(2px 2px at 51% 14%, #fff 48%, transparent 58%),
                radial-gradient(1.5px 1.5px at 63% 37%, #fff 48%, transparent 58%),
                radial-gradient(2px 2px at 73% 19%, #fff 48%, transparent 58%),
                radial-gradient(1.5px 1.5px at 85% 43%, #fff 48%, transparent 58%),
                radial-gradient(2px 2px at 94% 12%, #fff 48%, transparent 58%),
                radial-gradient(1.5px 1.5px at 14% 72%, #fff 48%, transparent 58%),
                radial-gradient(2px 2px at 33% 84%, #fff 48%, transparent 58%),
                radial-gradient(1.5px 1.5px at 58% 69%, #fff 48%, transparent 58%),
                radial-gradient(2px 2px at 79% 82%, #fff 48%, transparent 58%);
            opacity: 0.7;
        }

        .sky-celestial {
            position: absolute;
            top: 115px;
            right: 10%;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #ffd15c;
            box-shadow: 0 0 42px rgba(255, 190, 72, 0.72);
        }

        /* =================================
           ENCABEZADO
        ================================= */

        .store-header {
            position: sticky;
            top: 0;
            z-index: 50;
            min-height: 82px;
            padding: 8px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand img {
            width: 66px;
            height: 66px;
            object-fit: contain;
        }

        .brand h2 {
            margin: 0;
            color: var(--green-dark);
            font-size: 1.2rem;
            font-weight: 700;
        }

        .btn-cerrar {
            background: var(--green);
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-cerrar:hover {
            background: var(--green-dark);
        }

        /* =================================
           CONTENEDOR PRINCIPAL
        ================================= */

        .contenedor {
            display: flex;
            flex-direction: row;
            align-items: stretch;
            min-height: calc(100vh - 82px);
        }

        /* =================================
           NAVBAR VERTICAL
        ================================= */

        .sidebar {
            width: 265px;
            min-width: 265px;
            flex-shrink: 0;
            padding: 28px 16px;
            background: rgba(255, 255, 255, 0.96);
            border-right: 1px solid var(--line);
            box-shadow: 2px 0 15px rgba(0,0,0,0.08);
        }

        .sidebar h3 {
            margin: 5px 10px 25px;
            color: var(--green-dark);
            font-size: 1.05rem;
            font-weight: 700;
        }

        .sidebar a {
            display: block;
            color: #3e5148;
            padding: 14px 13px;
            margin-bottom: 8px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.activo {
            background: var(--green);
            color: white;
        }

        /* =================================
           ÁREA CENTRAL
        ================================= */

        .contenido {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .contenido-principal {
            width: 100%;
            min-height: 500px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.28);
            border-radius: 14px;
            background: rgba(255,255,255,0.96);
            color: var(--ink);
            box-shadow: 0 16px 36px rgba(5,14,20,0.14);
        }

        .contenido-principal h1,
        .contenido-principal h2 {
            color: var(--green-dark);
        }

        .contenido-principal input,
        .contenido-principal select,
        .contenido-principal textarea,
        .contenido-principal button {
            font-family: inherit;
        }

        /* =================================
           TABLET: NAVBAR SIGUE VERTICAL
        ================================= */

        @media(max-width: 850px) {

            .contenedor {
                flex-direction: row;
            }

            .sidebar {
                width: 220px;
                min-width: 220px;
                padding: 20px 10px;
            }

            .sidebar h3 {
                margin: 5px 8px 20px;
                font-size: 0.95rem;
            }

            .sidebar a {
                display: block;
                padding: 12px 8px;
                margin-bottom: 8px;
                font-size: 0.78rem;
            }

            .contenido {
                flex: 1;
                min-width: 0;
                padding: 18px;
            }

            .contenido-principal {
                padding: 20px;
            }
        }

        /* =================================
           CELULARES: NAVBAR VERTICAL
        ================================= */

        @media(max-width: 500px) {

            .store-header {
                padding: 8px 12px;
            }

            .brand {
                gap: 8px;
            }

            .brand img {
                width: 48px;
                height: 48px;
            }

            .brand h2 {
                font-size: 0.85rem;
            }

            .btn-cerrar {
                padding: 9px 10px;
                font-size: 0.72rem;
            }

            .contenedor {
                flex-direction: row;
                overflow-x: auto;
                align-items: stretch;
            }

            .sidebar {
                width: 160px;
                min-width: 160px;
                padding: 15px 8px;
            }

            .sidebar h3 {
                font-size: 0.85rem;
                margin: 5px 5px 15px;
            }

            .sidebar a {
                display: block;
                padding: 10px 7px;
                font-size: 0.70rem;
                margin-bottom: 7px;
            }

            .contenido {
                flex: 1;
                min-width: 300px;
                padding: 12px;
            }

            .contenido-principal {
                padding: 15px;
                min-height: 450px;
            }
        }

        /* =================================
           MOVIMIENTO REDUCIDO
        ================================= */

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }

    </style>

    @stack('css')
</head>

<body>

    {{-- Fondo de cielo SunGo --}}
    <div class="sky-effects">
        <div class="sky-clouds"></div>
        <div class="sky-stars"></div>
        <div class="sky-celestial"></div>
    </div>

    {{-- ENCABEZADO --}}
    <header class="store-header">

        <div class="brand">

            {{-- Logo SunGo --}}
            <img src="{{ asset('imagenes/logo.png') }}" alt="Logo SunGo">

            <h2>SunGo | Administrador</h2>

        </div>

        <form method="POST" action="{{ route('administrador.logout') }}">
            @csrf

            <button type="submit" class="btn-cerrar">
                Cerrar sesión
            </button>
        </form>

    </header>

    {{-- CONTENEDOR GENERAL --}}
    <div class="contenedor">

        {{-- NAVBAR VERTICAL --}}
        <aside class="sidebar">

            <h3>Menú principal</h3>

            <a href="{{ route('administrador.dashboard') }}"
               class="{{ request()->routeIs('administrador.dashboard') ? 'activo' : '' }}">
                🏠 Inicio
            </a>

            <a href="{{ route('administrador.perfil') }}"
               class="{{ request()->routeIs('administrador.perfil*') ? 'activo' : '' }}">
                👤 Mi perfil
            </a>

            <a href="{{ route('administrador.productos.create') }}"
               class="{{ request()->routeIs('administrador.productos.create') ? 'activo' : '' }}">
                ➕ Agregar productos
            </a>

            <a href="{{ route('administrador.productos') }}"
               class="{{ request()->routeIs('administrador.productos') || request()->routeIs('administrador.productos.edit') ? 'activo' : '' }}">
                📦 Consultar / Modificar productos
            </a>

            <a href="{{ route('administrador.secciones') }}"
               class="{{ request()->routeIs('administrador.secciones*') ? 'activo' : '' }}">
                📑 Administrar secciones
            </a>

            <a href="{{ route('administrador.contenido') }}"
               class="{{ request()->routeIs('administrador.contenido*') ? 'activo' : '' }}">
                📋 Administrar contenido
            </a>

        </aside>

        {{-- ÁREA DONDE SE CARGAN LAS VISTAS --}}
        <main class="contenido">

            <div class="contenido-principal">

                @yield('contenido')

            </div>

        </main>

    </div>

    @stack('js')

</body>
</html>


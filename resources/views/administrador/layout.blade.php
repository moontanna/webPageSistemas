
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

        /* FONDO DE CIELO */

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

        /* CONTENEDOR PRINCIPAL */

        .contenedor {
            display: flex;
            flex-direction: row;
            align-items: stretch;
            min-height: 100vh;
        }

        /* NAVBAR VERTICAL */

        .sidebar {
            width: 265px;
            min-width: 265px;
            flex-shrink: 0;
            min-height: 100vh;
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.96);
            border-right: 1px solid var(--line);
            box-shadow: 2px 0 15px rgba(0,0,0,0.08);
        }

        /* LOGO Y NOMBRE */

        .sidebar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 5px 5px 20px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--line);
        }

        .sidebar-brand img {
            display: block;
            align-self: center;
            width: 120px;
            height: 120px;
            margin: 0 auto;
            object-fit: contain;
        }

        .sidebar-brand h2 {
            margin: 8px 0 0;
            color: var(--green-dark);
            font-size: 1.05rem;
            font-weight: 700;
        }

        .sidebar h3 {
            margin: 5px 10px 18px;
            color: var(--green-dark);
            font-size: 0.95rem;
            font-weight: 700;
        }

        .sidebar a {
            display: block;
            color: #3e5148;
            padding: 13px 12px;
            margin-bottom: 8px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.84rem;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.activo {
            background: var(--green);
            color: white;
        }

        /* CERRAR SESIÓN ABAJO */

        .sidebar-logout {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid var(--line);
        }

        .sidebar-logout button {
            width: 100%;
            background: #fff0ed;
            color: #b53b2c;
            border: 1px solid #f2d0ca;
            padding: 12px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .sidebar-logout button:hover {
            background: #b53b2c;
            color: white;
        }

        /* ÁREA CENTRAL */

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

        /* TABLET */

        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
                padding: 20px 10px;
            }

            .sidebar-brand img {
                width: 100px;
                height: 100px;
            }

            .sidebar-brand h2 {
                font-size: 0.9rem;
            }

            .sidebar h3 {
                font-size: 0.9rem;
            }

            .sidebar a {
                padding: 12px 8px;
                font-size: 0.76rem;
            }

            .contenido {
                padding: 18px;
            }

            .contenido-principal {
                padding: 20px;
            }
        }

        /* CELULARES */

        @media(max-width: 500px) {
            .sidebar {
                width: 155px;
                min-width: 155px;
                padding: 15px 8px;
            }

            .sidebar-brand img {
                width: 80px;
                height: 80px;
            }

            .sidebar-brand h2 {
                font-size: 0.75rem;
            }

            .sidebar h3 {
                font-size: 0.78rem;
                margin: 5px 5px 15px;
            }

            .sidebar a {
                padding: 10px 7px;
                font-size: 0.68rem;
                margin-bottom: 7px;
            }

            .sidebar-logout button {
                padding: 10px 5px;
                font-size: 0.68rem;
            }

            .contenido {
                min-width: 0;
                padding: 10px;
            }

            .contenido-principal {
                padding: 14px;
                min-height: 450px;
            }
        }

        /* MOVIMIENTO REDUCIDO */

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

    {{-- FONDO DE CIELO --}}
    <div class="sky-effects">
        <div class="sky-clouds"></div>
        <div class="sky-stars"></div>
        <div class="sky-celestial"></div>
    </div>

    {{-- CONTENEDOR GENERAL --}}
    <div class="contenedor">

        {{-- NAVBAR VERTICAL --}}
        <aside class="sidebar">

            {{-- LOGO --}}
            <div class="sidebar-brand">
                <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo Energía Solar">
                <h2>Administrador</h2>
            </div>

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

            {{-- CERRAR SESIÓN --}}
            <div class="sidebar-logout">
                <form method="POST" action="{{ route('administrador.logout') }}">
                    @csrf
                    <button type="submit">
                        🚪 Cerrar sesión
                    </button>
                </form>
            </div>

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

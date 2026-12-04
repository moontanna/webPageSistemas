<style>
    .sungo-navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        width: 100%;
        min-height: 72px;
        padding: 0 26px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        border-bottom: 1px solid #e0e7e2;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        font-family: 'Poppins', sans-serif;
    }

    .sungo-logo {
        display: flex;
        flex-shrink: 0;
        align-items: center;
    }

    .sungo-logo img {
        display: block;
        width: 74px;
        height: 82px;
        object-fit: contain;
    }

    .sungo-nav {
        display: flex;
        align-items: center;
        gap: 20px;
        font-size: 0.92rem;
        font-weight: 600;
    }

    .sungo-nav > a {
        color: #3e5148;
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .sungo-nav > a:hover,
    .sungo-nav > a[aria-current="page"] {
        color: #28734f;
    }

    .sungo-nav > a.btn-contact {
        padding: 9px 16px;
        border-radius: 6px;
        background: #28734f;
        color: #fff;
    }

    .sungo-nav > a.btn-contact:hover {
        background: #19543a;
        color: #fff;
    }

    .sungo-toggle {
        display: none;
        width: 44px;
        height: 44px;
        border: 1px solid #a9cbb8;
        border-radius: 6px;
        background: transparent;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
    }

    .sungo-toggle span,
    .sungo-toggle span::before,
    .sungo-toggle span::after {
        display: block;
        position: relative;
        width: 22px;
        height: 2px;
        border-radius: 2px;
        background: #19543a;
        content: "";
    }

    .sungo-toggle span::before { position: absolute; top: -7px; }
    .sungo-toggle span::after { position: absolute; top: 7px; }

    @media (max-width: 1024px) {
        .sungo-navbar { padding: 8px 18px; }
        .sungo-logo img { width: 52px; height: 58px; }
        .sungo-toggle { display: inline-flex; }

        .sungo-nav {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 18px;
            left: 18px;
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
            padding: 18px 16px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #e0e7e2;
            box-shadow: 0 10px 24px rgba(23, 43, 37, 0.12);
        }

        .sungo-nav.open { display: flex; }
        .sungo-nav > a.btn-contact { width: 100%; text-align: center; }
    }
</style>

<header class="sungo-navbar">
    <a class="sungo-logo" href="/" aria-label="SunGo, inicio">
        <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo Energía Solar">
    </a>

    <button class="sungo-toggle" id="sungoNavToggle" aria-label="Abrir menú" aria-expanded="false">
        <span></span>
    </button>

    <nav class="sungo-nav" id="sungoMainNav" aria-label="Navegación principal">
        <a href="/" @if(request()->is('/')) aria-current="page" @endif>Inicio</a>
        <a href="/#about">Nosotros</a>
        <a href="/#products">Productos</a>
        <a href="{{ route('ventas') }}" @if(request()->is('ventas') || request()->is('tienda')) aria-current="page" @endif>Tienda</a>
        <a href="{{ route('calculadora') }}" @if(request()->is('calculadora')) aria-current="page" @endif>Calculadora</a>
        <a href="{{ route('preguntasfrecuentes') }}" @if(request()->is('preguntasfrecuentes')) aria-current="page" @endif>Preguntas frecuentes</a>
        <a href="{{ route('contact') }}" @if(request()->is('contact')) aria-current="page" @endif>Contactar</a>


        @include('vistasparciales.usermenu')
    </nav>
</header>

<script>
    (function () {
        const toggleBtn = document.getElementById('sungoNavToggle');
        const mainNav = document.getElementById('sungoMainNav');
        if (toggleBtn && mainNav) {
            toggleBtn.addEventListener('click', function () {
                const isOpen = mainNav.classList.toggle('open');
                toggleBtn.setAttribute('aria-expanded', String(isOpen));
            });
        }
    })();
</script>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SunGo | Calculadora solar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
 :root {
            --bg: #f2f2f2;
            --page-text: #132532;
            --text: #111111;
            --muted: #5f5f5f;
            --green: #4d9c5e;
            --green-dark: #2f7a47;
            --green-soft: #dfeee2;
            --footer: #0e0e0e;
            --card-bg: #ffffff;
            --border: #dfe3e8;
            --content-width: 1220px;
            --panel-background: rgba(10, 20, 28, 0.42);
        }
* { box-sizing: border-box; }
html { scroll-behavior: smooth; }

        body {
            position: relative;
            isolation: isolate;
            margin: 0;
            background: linear-gradient(180deg,
                rgba(117, 198, 255, 0.96) 0%,
                rgba(244, 195, 92, 0.9) 28%,
                rgba(168, 126, 255, 0.72) 55%,
                rgba(19, 32, 89, 0.96) 78%,
                rgba(5, 15, 36, 1) 100%);
            color: var(--page-text);
            font-family: 'Poppins', sans-serif;
            transition: background 0.8s ease;
        }

        .calculadora-wrap h1 {
            margin: 0;
            color: #b9ef75;
            font-size: clamp(1.8rem, 3vw, 2.25rem);
            line-height: 1.15;
        }

        .calculadora-intro {
            margin: 10px 0 24px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.5;
        }

        .calculadora-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .calculadora-form-section {
            min-width: 0;
            margin: 0;
            padding: 0;
            border: 0;
        }

        .calculadora-form-section + .calculadora-form-section {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.24);
        }

        .calculadora-form-section legend {
            margin-bottom: 12px;
            padding: 0;
            color: #d9ffee;
            font-size: 1rem;
            font-weight: 700;
        }

        .calculadora-form-grid--receipt {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .calculadora-form-grid--receipt .calculadora-field:last-child {
            grid-column: auto;
        }

        .calculadora-field {
            min-width: 0;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.07);
        }

        .calculadora-field label {
            margin: 0 0 8px;
            line-height: 1.4;
        }

        .calculadora-field small {
            display: block;
            margin-top: 6px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.8rem;
            line-height: 1.45;
        }

        .calculadora-submit {
            margin-top: 22px;
        }

header {
    background: #174c35;
    color: white;
    padding: 24px 8%;
}

header h1 { color: #b9ef75; margin: 0; }

main {
    width: min(calc(100% - 40px), var(--content-width));
    margin: 35px auto;
    padding: 0;
}

.calculadora-wrap {
    width: min(100%, 1120px);
    margin: 0 auto;
    padding: 40px clamp(24px, 4vw, 48px);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 15px;
    background: var(--panel-background);
    color: #fff;
    box-shadow: 0 16px 36px rgba(5, 14, 20, 0.14);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

h2 { color: #b9ef75; }

label {
    display: block;
    font-weight: bold;
    margin: 17px 0 8px;
}

input, select {
    width: 100%;
    padding: 13px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 8px;
    font-size: 16px;
}

button {
    width: 100%;
    margin-top: 22px;
    padding: 14px;
    background: #24764d;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.resultado {
    display: none;
    background: rgba(255, 255, 255, 0.12);
    padding: 20px;
    border-radius: 12px;
    margin-top: 22px;
    scroll-margin-top: 100px;
}

.resultado strong {
    color: #d9ffee;
    font-size: 25px;
}

.resultado h2 {
    margin: 0 0 16px;
}

.resultado-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.resultado-item {
    min-width: 0;
    padding: 14px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.08);
}

.resultado-item p {
    margin: 0 0 8px;
    font-size: 0.88rem;
    line-height: 1.4;
}

.resultado-item strong {
    display: block;
    font-size: 1.1rem;
    line-height: 1.25;
}

.ahorro-estimado {
    margin-top: 14px;
    padding: 16px;
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 10px;
    background: rgba(36, 118, 77, 0.28);
}

.ahorro-estimado h3 {
    margin: 0 0 10px;
    color: #d9ffee;
}

.ahorro-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 14px;
}

.ahorro-grid p {
    margin: 0 0 6px;
}

.ahorro-grid strong {
    display: block;
    font-size: 1.25rem;
}

.nota {
    max-width: 850px;
    margin: 12px auto 0;
    color: rgba(255, 255, 255, 0.82);
    font-size: 13px;
    line-height: 1.6;
}

@media (max-width: 760px) {
    .calculadora-wrap {
        padding: 24px;
    }

    .calculadora-form-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .calculadora-form-grid--receipt .calculadora-field:last-child {
        grid-column: auto;
    }

    .resultado-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 420px) {
    .calculadora-wrap {
        padding: 20px 16px;
    }

    .resultado {
        padding: 16px;
    }

    .resultado h2 {
        font-size: 1.2rem;
    }

    .resultado-item {
        padding: 9px;
    }

    .resultado-item p {
        font-size: 0.78rem;
    }

    .resultado-item strong,
    .ahorro-grid strong {
        font-size: 0.95rem;
    }

    .ahorro-estimado {
        padding: 12px;
    }
}
        .sky-effects {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .sky-clouds,
        .sky-stars {
            position: absolute;
            inset: 0;
        }

        .sky-clouds {
            background: url('https://images.unsplash.com/photo-1499346030926-9a72daac6c63?auto=format&fit=crop&w=1920&q=85') center 45% / cover no-repeat;
            opacity: var(--cloud-opacity, 0.36);
            mix-blend-mode: soft-light;
            transition: opacity 0.8s ease;
        }

        .sky-stars {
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
            opacity: var(--stars-opacity, 0);
            transition: opacity 1s ease;
        }

        .sky-celestial {
            position: absolute;
            top: 13vh;
            right: 16vw;
            width: clamp(66px, 8vw, 100px);
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 50%;
            background: var(--orb-color, #ffd15c);
            box-shadow: 0 0 42px var(--orb-glow, rgba(255, 190, 72, 0.72));
            transform: translateY(var(--orb-y, 0px));
            transition: background 0.8s ease, box-shadow 0.8s ease, transform 0.8s ease;
        }

        .sky-celestial::before {
            position: absolute;
            top: -3%;
            left: 0;
            width: 96%;
            height: 96%;
            border-radius: 50%;
            background: #08162d;
            content: "";
            opacity: var(--moon-shadow-opacity, 0);
            transform: translateX(var(--moon-shadow-x, 140%));
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        img {
            max-width: 100%;
            display: block;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .page-shell {
            max-width: 1220px;
            margin: 0 auto;
            padding: 0 18px 60px;
        }

        .topbar {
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
            gap: 24px;
            border-bottom: 1px solid #e0e7e2;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
        }

        .logo {
            display: flex;
            flex-shrink: 0;
            align-items: center;
        }

        .logo img {
            display: block;
            width: 58px;
            height: 64px;
            object-fit: contain;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 26px;
            font-size: 0.94rem;
            font-weight: 600;
        }

        .nav-toggle {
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

        .nav-toggle span,
        .nav-toggle span::before,
        .nav-toggle span::after {
            display: block;
            position: relative;
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: #19543a;
            content: "";
        }

        .nav-toggle span::before {
            position: absolute;
            top: -7px;
        }

        .nav-toggle span::after {
            position: absolute;
            top: 7px;
        }

        .nav a {
            color: #3e5148;
        }

        .nav a:hover {
            color: #28734f;
        }

        .nav-button {
            border: 1px solid #28734f;
            border-radius: 6px;
            background: #28734f;
            color: #fff;
            padding: 10px 16px;
            font-weight: 600;
        }

        .nav a.nav-button,
        .nav a.nav-button:hover {
            color: #fff;
        }

        .hero-copy {
            max-width: 1220px;
            margin: 0 auto;
            min-height: 470px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            text-align: center;
            padding: 130px 20px 40px;
        }

        .glass-panel {
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 14px;
            background: var(--panel-background);
            color: #fff;
            box-shadow: 0 16px 36px rgba(5, 14, 20, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .hero-glass {
            width: min(850px, 100%);
            padding: 32px 36px;
        }

        .hero-copy h1 {
            margin: 0;
            font-size: clamp(2.5rem, 5vw, 5rem);
            line-height: 0.98;
            letter-spacing: -0.02em;
            font-weight: 800;
        }

        .hero-copy p {
            margin: 16px 0 0;
            font-size: clamp(1.05rem, 2vw, 1.7rem);
            font-weight: 400;
            opacity: 0.96;
        }

        .hero-copy .cta {
            margin-top: 28px;
            display: inline-block;
            background: rgba(46, 178, 92, 0.9);
            color: #fff;
            border-radius: 10px;
            padding: 0.9rem 1.8rem;
            font-weight: 700;
            box-shadow: 0 12px 22px rgba(13, 120, 74, 0.35);
        }
        
        /* ===== Sección ¿Quiénes somos? ===== */
        .top-intro {
            margin-top: 34px;
            display: grid;
            grid-template-columns: minmax(260px, 0.75fr) 1.5fr;
            gap: 26px;
            align-items: stretch;
        }

        .about-image {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(10, 18, 22, 0.12);
            min-height: 260px;
            max-height: 520px;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .intro-copy {
            font-size: 1.05rem;
            line-height: 1.55;
            padding: 28px 32px;
            color: #fff;
        }

        .intro-copy h2 {
            font-size: clamp(2.1rem, 3vw, 3.1rem);
            margin: 0 0 16px;
            letter-spacing: -0.02em;
            line-height: 1.08;
            font-weight: 800;
        }

        .intro-copy > p { margin: 0 0 22px; }

        .benefit-content {
            padding: 20px 0 0;
            border-top: 1px solid rgba(255, 255, 255, 0.28);
        }

        .benefit-content h3 {
            margin: 0 0 10px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
        }

        .benefit-content ul {
            margin: 0 0 20px;
            padding-left: 18px;
            color: #fff;
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .btn-primary {
            display: inline-block;
            background: var(--green);
            color: #fff;
            border-radius: 10px;
            padding: 0.8rem 1.5rem;
            font-weight: 700;
            min-width: 150px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        /* ===== Sección Productos ===== */
        .product-lineup {
            margin-top: 72px;
            padding: 28px 24px 32px;
        }

        .top-intro,
        .product-lineup {
            scroll-margin-top: 92px;
        }

        .product-lineup h2 {
            display: block;
            margin: 0 0 24px;
            padding: 0;
            font-size: clamp(2rem, 3vw, 2.8rem);
            letter-spacing: -0.02em;
            font-weight: 800;
            color: #fff;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .product-shop-link {
            margin-top: 28px;
            text-align: center;
        }

        .product-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            padding: 12px 12px 20px;
            border: 1px solid #dedede;
            border-radius: 4px;
            background: #fff;
            color: #202020;
            box-shadow: 0 2px 9px rgba(15, 23, 42, 0.08);
            transition: transform 180ms ease, box-shadow 180ms ease;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        }

        .product-image {
            height: 270px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 16px;
            border-radius: 10px;
            background: #fff;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-card h3 {
            min-height: 3.6em;
            margin: 0 0 12px;
            font-size: 0.92rem;
            font-weight: 500;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: #68727a;
            font-size: 0.88rem;
        }

        .rating-stars {
            color: #f26516;
            font-size: 1.18rem;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .rating-stars .empty {
            color: #d8d8d8;
        }

        .product-sku {
            color: #78818a;
            font-size: 0.8rem;
        }

        .product-price {
            display: flex;
            align-items: flex-start;
            gap: 2px;
            margin-top: auto;
            padding-top: 28px;
            color: #202020;
            font-size: 1.55rem;
            line-height: 1;
        }

        .product-price strong {
            font-weight: 700;
        }

        .product-price sup {
            margin-top: 2px;
            font-size: 0.62rem;
            font-weight: 700;
        }

        footer {
            margin-top: 80px;
            background: #0e0e0e;
            color: #f2f2f2;
            padding: 34px 0 26px;
        }

        .footer-inner {
            max-width: 1220px;
            margin: 0 auto;
            padding: 0 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
        }

        .footer-brand {
            display: grid;
            gap: 14px;
        }

        .footer-brand p {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 400;
            color: #ebebeb;
        }

        .socials {
            display: flex;
            gap: 10px;
            font-size: 1.1rem;
            color: #fff;
        }

        .socials span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .footer-contact {
            text-align: right;
            font-size: 0.95rem;
            line-height: 1.8;
            color: #d7d7d7;
        }

        @media (max-width: 980px) {
            .topbar {
                flex-wrap: wrap;
                justify-content: space-between;
            }

            .nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px 18px;
            }

            .top-intro {
                grid-template-columns: 1fr;
            }

            .about-image {
                min-height: 0;
                height: 260px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }

            .footer-contact {
                text-align: center;
            }
        }

        @media (max-width: 640px) {
            .hero-copy {
                min-height: 440px;
                padding: 104px 16px 50px;
            }

            .sky-celestial {
                top: 14vh;
                right: 9vw;
                width: 66px;
            }

            .hero-glass { padding: 24px 18px; }

            .intro-copy { padding: 20px; }

            .product-lineup { padding: 20px 14px 24px; }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .product-image {
                height: 250px;
            }

            .topbar {
                padding: 8px 18px;
            }

            .logo img {
                width: 49px;
                height: 54px;
            }

            .nav-toggle {
                display: inline-flex;
            }

            .nav {
                display: none;
                position: absolute;
                top: calc(100% + 10px);
                right: 18px;
                left: 18px;
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
                padding: 18px 16px;
                border-radius: 6px;
                background: #fff;
                border: 1px solid #e0e7e2;
                box-shadow: 0 10px 24px rgba(23, 43, 37, 0.12);
            }

            .nav.open {
                display: flex;
            }

            .nav.open a {
                color: #3e5148;
            }

            .nav.open a.nav-button,
            .nav.open a.nav-button:hover {
                color: #fff;
            }

            .nav-button {
                width: 100%;
                text-align: center;
            }

        
}
    </style>
</head>
<body>
    <div class="sky-effects" aria-hidden="true">
        <div class="sky-clouds"></div>
        <div class="sky-stars"></div>
        <div class="sky-celestial"></div>
    </div>

    <header>
        @include('vistasparciales.navbar')

    </header>


<main class="page">
    <section class="calculadora-wrap">
        <div class ="calculadora-left">
            <h1>Calcula tu sistema de paneles solares</h1>
            <p class="calculadora-intro">
                Ingresa los datos de tu recibo y cuéntanos sobre tu techo.
                Con eso estimaremos qué sistema podría instalar la agencia.
            </p>

            <fieldset class="calculadora-form-section">
                <legend>Datos de tu recibo</legend>
                <div class="calculadora-form-grid calculadora-form-grid--receipt">
                    <div class="calculadora-field">
                        <label for="consumo">¿Cuántos kWh indica tu recibo?</label>
                        <input id="consumo" type="number" min="1" step="any"
                               placeholder="Ej. 450" aria-describedby="ayuda-consumo" required>
                        <small id="ayuda-consumo">
                            Anota el consumo del periodo, no el importe en pesos.
                        </small>
                    </div>

                    <div class="calculadora-field">
                        <label for="dias">¿Cuántos días incluye el recibo?</label>
                        <select id="dias" aria-describedby="ayuda-dias" required>
                            <option value="30">30 días</option>
                            <option value="31">31 días</option>
                            <option value="28">28 días</option>
                            <option value="60" selected>60 días</option>
                            <option value="61">61 días</option>
                            <option value="62">62 días</option>
                        </select>
                        <small id="ayuda-dias">
                            Revisa las fechas del periodo facturado.
                        </small>
                    </div>

                    <div class="calculadora-field">
                        <label for="importeRecibo">¿Cuánto pagaste en ese recibo?</label>
                        <input id="importeRecibo" type="number" min="1" step="any"
                               placeholder="Ej. 1800" aria-describedby="ayuda-importe" required>
                        <small id="ayuda-importe">
                            Importe total del mismo periodo, en pesos.
                        </small>
                    </div>
                </div>
            </fieldset>

            <fieldset class="calculadora-form-section">
                <legend>Condiciones de tu techo</legend>
                <div class="calculadora-form-grid">
                    <div class="calculadora-field">
                        <label for="sombras">¿Tu techo recibe sombra durante el día?</label>
                        <select id="sombras" aria-describedby="ayuda-sombras">
                            <option value="1" selected>No, recibe sol directo</option>
                            <option value="0.85">Sí, durante algunas horas</option>
                            <option value="0.65">Sí, la mayor parte del día</option>
                        </select>
                        <small id="ayuda-sombras">
                            Las sombras pueden reducir la energía que producen los paneles.
                        </small>
                    </div>

                    <div class="calculadora-field">
                        <label for="areaTecho">¿Cuánto espacio libre tienes en el techo?</label>
                        <input id="areaTecho" type="number" min="0" step="any"
                               placeholder="Ej. 20 m²" aria-describedby="ayuda-area" required>
                        <small id="ayuda-area">
                            Área libre sin obstáculos; estimamos 3 m² por panel.
                        </small>
                    </div>
                </div>
            </fieldset>

            <button class="calculadora-submit" type="button" onclick="calcular()">
                Calcular mi sistema solar
            </button>

        <div class="resultado" id="resultado" aria-live="polite">
            <h2>Propuesta preliminar de instalación</h2>
            <div class="resultado-grid">
                <div class="resultado-item">
                    <p>Consumo mensual estimado:</p>
                    <strong id="mensual"></strong>
                </div>
                <div class="resultado-item">
                    <p>Panel recomendado:</p>
                    <strong id="panelRecomendado"></strong>
                </div>
                <div class="resultado-item">
                    <p>Cantidad de paneles:</p>
                    <strong id="cantidad"></strong>
                </div>
                <div class="resultado-item">
                    <p>Potencia total instalada:</p>
                    <strong id="potencia"></strong>
                </div>
            </div>

            <div class="ahorro-estimado">
                <h3>Ahorro estimado</h3>
                <div class="ahorro-grid">
                    <div>
                        <p>Ahorro de energía mensual:</p>
                        <strong id="ahorroEnergia"></strong>
                    </div>
                    <div>
                        <p>Ahorro estimado al mes:</p>
                        <strong id="ahorroDineroMensual"></strong>
                    </div>
                    <div>
                        <p>Ahorro estimado al año:</p>
                        <strong id="ahorroDineroAnual"></strong>
                    </div>
                </div>
            </div>

            <p id="detalle">
                La agencia debe validar la ubicación, las sombras y las
                condiciones del techo antes de definir la instalación final.
            </p>
            <p class="nota">
                Estos resultados son una estimación inicial y no garantizan
                que dejes de pagar el recibo de CFE. El ahorro se calcula con
                el consumo y el importe que ingresaste; el monto real puede
                variar según tu tarifa y las condiciones de instalación.
                Consulta las
                <a href="https://app.cfe.mx/Aplicaciones/CCFE/Tarifas/TarifasCRECasa/Casa.aspx"
                   target="_blank" rel="noopener noreferrer">tarifas vigentes de CFE</a>.
            </p>
        </div>
    </section>

</main>

<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <p>La energía del sol impulsa tu futuro</p>
            <div class="socials" aria-label="Redes sociales">
                <span>f</span>
                <span>in</span>
                <span>◎</span>
                <span>◌</span>
            </div>
        </div>

        <div class="footer-contact">
            Mérida, Yucatán.<br>
            WhatsApp: (999) 123-4567<br>
            Correo: atencion@sun.go.mx
        </div>
    </div>
</footer>

<script>
function calcular() {
    const camposObligatorios = ["consumo", "dias", "importeRecibo", "areaTecho"]
        .map(id => document.getElementById(id));
    const campoInvalido = camposObligatorios.find(campo => !campo.checkValidity());

    if (campoInvalido) {
        campoInvalido.reportValidity();
        return;
    }

    const consumo = Number(document.getElementById("consumo").value);
    const dias = Number(document.getElementById("dias").value);
    const importeReciboTexto =
        document.getElementById("importeRecibo").value.trim();
    const areaTechoTexto = document.getElementById("areaTecho").value.trim();
    const factorSombra = Number(document.getElementById("sombras").value);
    const horasSolaresEstimadas = 5;
    const potenciaPanelWatts = 550;
    const importeRecibo = Number(importeReciboTexto);
    const areaTechoM2 = Number(areaTechoTexto);

    if (!Number.isFinite(consumo) || consumo <= 0) {
        alert("Ingresa el consumo en kWh que aparece en tu recibo.");
        return;
    }

    if (!Number.isFinite(dias) || dias <= 0 ||
        !Number.isFinite(factorSombra) || factorSombra <= 0 || factorSombra > 1) {
        alert("Revisa los días del recibo y la opción de sombra del techo.");
        return;
    }

    if (!Number.isFinite(importeRecibo) || importeRecibo <= 0) {
        alert("Ingresa un importe válido en pesos.");
        return;
    }

    if (!Number.isFinite(areaTechoM2) || areaTechoM2 < 0) {
        alert("Ingresa un área válida en metros cuadrados.");
        return;
    }

    const consumoDiario = consumo / dias;
    const consumoMensual = consumoDiario * 30;

    const rendimiento = 0.80 * factorSombra;
    const potenciaNecesariaKW =
        consumoDiario / (horasSolaresEstimadas * rendimiento);
    const areaPorPanelM2 = 3;
    const panelesNecesarios = Math.ceil(
        potenciaNecesariaKW * 1000 / potenciaPanelWatts
    );
    const panelesMaximosPorArea = Math.floor(areaTechoM2 / areaPorPanelM2);
    const paneles = Math.min(panelesNecesarios, panelesMaximosPorArea);
    const potenciaInstaladaKW = paneles * potenciaPanelWatts / 1000;
    const produccionMensualEstimada =
        potenciaInstaladaKW * horasSolaresEstimadas * rendimiento * 30;
    const ahorroEnergiaMensual =
        Math.min(consumoMensual, produccionMensualEstimada);
    const costoEfectivoKwhMXN = importeRecibo / consumo;
    let ahorroPesosMensual =
        ahorroEnergiaMensual * costoEfectivoKwhMXN;

    ahorroPesosMensual = Math.min(
        ahorroPesosMensual,
        importeRecibo * 30 / dias
    );

    const areaRequeridaM2 = panelesNecesarios * areaPorPanelM2;
    const areaUtilizadaM2 = paneles * areaPorPanelM2;
    const formatoMoneda = new Intl.NumberFormat("es-MX", {
        style: "currency",
        currency: "MXN",
        maximumFractionDigits: 0
    });

    document.getElementById("mensual").textContent =
        consumoMensual.toFixed(1) + " kWh/mes";

    document.getElementById("panelRecomendado").textContent =
        potenciaPanelWatts + " W";

    document.getElementById("potencia").textContent =
        potenciaInstaladaKW.toFixed(2) + " kWp";

    document.getElementById("cantidad").textContent =
        paneles + (paneles === 1 ? " panel" : " paneles");

    let detalleArea;

    if (paneles < panelesNecesarios) {
        detalleArea = "El espacio disponible permite instalar hasta " +
            paneles + " paneles. Para cubrir el consumo estimado se " +
            "necesitarían " + panelesNecesarios + ", en un área aproximada " +
            "de " + areaRequeridaM2.toFixed(1) + " m².";
    } else {
        detalleArea = "El espacio disponible es suficiente para instalar " +
            "los " + paneles + " paneles propuestos; ocuparían cerca de " +
            areaUtilizadaM2.toFixed(1) + " m².";
    }

    document.getElementById("ahorroEnergia").textContent =
        ahorroEnergiaMensual.toFixed(1) + " kWh/mes";

    document.getElementById("ahorroDineroMensual").textContent =
        formatoMoneda.format(ahorroPesosMensual) + " MXN";

    document.getElementById("ahorroDineroAnual").textContent =
        formatoMoneda.format(ahorroPesosMensual * 12) + " MXN";

    document.getElementById("detalle").textContent =
        "La propuesta considera paneles de " + potenciaPanelWatts +
        " W y un promedio de " + horasSolaresEstimadas +
        " horas de sol al día. La producción se ajusta según la sombra " +
        "indicada. " + detalleArea +
        " La agencia deberá revisar el techo y la ubicación para confirmar " +
        "el sistema adecuado.";

    document.getElementById("resultado").style.display = "block";
    document.getElementById("resultado").scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
}
</script>
</main>
</body>
</html>

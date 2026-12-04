<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada | SunGo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow: hidden;
        }

        /* ===== Cielo (igual que en la página de inicio) ===== */
        .cielo,
        .cielo div {
            position: fixed;
            inset: 0;
            pointer-events: none;
        }

        .cielo {
            z-index: -1;
            overflow: hidden;
        }

        /* Cielo de día */
        .cielo-dia {
            background: linear-gradient(180deg,
                rgba(117, 198, 255, 0.96) 0%,
                rgba(244, 195, 92, 0.9) 28%,
                rgba(168, 126, 255, 0.72) 55%,
                rgba(19, 32, 89, 0.96) 78%,
                rgba(5, 15, 36, 1) 100%);
        }

        /* Cielo de noche (aparece poco a poco) */
        .cielo-noche {
            background: linear-gradient(180deg,
                #0b1630 0%,
                #14234a 35%,
                #1c2d5e 60%,
                #0a1328 100%);
            opacity: 0;
            animation: aparecer 9s ease-in-out 1.5s forwards;
        }

        .nubes {
            background: url('https://images.unsplash.com/photo-1499346030926-9a72daac6c63?auto=format&fit=crop&w=1920&q=85') center 45% / cover no-repeat;
            opacity: 0.36;
            mix-blend-mode: soft-light;
            animation: desaparecer 9s ease-in-out 1.5s forwards;
        }

        .estrellas {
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
            opacity: 0;
            animation: aparecer 6s ease-in 6s forwards;
        }

        /* Sol que se convierte en luna */
        .cielo .astro {
            inset: auto;
            position: absolute;
            top: 13vh;
            right: 16vw;
            width: clamp(66px, 8vw, 100px);
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 50%;
            background: #ffd15c;
            box-shadow: 0 0 42px rgba(255, 190, 72, 0.72);
            animation: sol-a-luna 9s ease-in-out 1.5s forwards;
        }

        .cielo .astro::before {
            position: absolute;
            top: -3%;
            left: 0;
            width: 96%;
            height: 96%;
            border-radius: 50%;
            background: #08162d;
            content: "";
            opacity: 0;
            transform: translateX(140%);
            animation: sombra-luna 9s ease-in-out 1.5s forwards;
        }

        @keyframes aparecer {
            to { opacity: 1; }
        }

        @keyframes desaparecer {
            to { opacity: 0; }
        }

        @keyframes sol-a-luna {
            to {
                background: rgb(237, 244, 255);
                box-shadow: 0 0 42px rgba(188, 219, 255, 0.72);
                transform: translateY(12vh);
            }
        }

        @keyframes sombra-luna {
            to {
                opacity: 1;
                transform: translateX(38%);
            }
        }

        /* Si el usuario tiene desactivadas las animaciones, se muestra directo la noche */
        @media (prefers-reduced-motion: reduce) {
            .cielo * ,
            .cielo .astro::before {
                animation-duration: 0.01s !important;
                animation-delay: 0s !important;
            }
        }

        /* ===== Tarjeta ===== */
        .tarjeta {
            background: rgba(255, 255, 255, 0.95);
            max-width: 480px;
            width: 100%;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 16px 36px rgba(5, 14, 20, 0.25);
            text-align: center;
        }

        .logo img {
            height: 130px;
            width: auto;
        }

        .codigo {
            font-size: 90px;
            font-weight: 800;
            color: #16834b;
            margin: 10px 0 0;
            line-height: 1;
        }

        .codigo span {
            color: #f2b705;
        }

        h1 {
            color: #333;
            font-size: 22px;
            margin: 15px 0 10px;
        }

        p {
            color: #666;
            font-size: 15px;
            line-height: 1.5;
            margin: 0 0 25px;
        }

        .botones {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .boton {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }

        .boton-principal {
            background: #16834b;
            color: white;
        }

        .boton-principal:hover {
            background: #116638;
        }

        .boton-secundario {
            border: 2px solid #16834b;
            color: #16834b;
        }

        .boton-secundario:hover {
            background: #e8f5e9;
        }
    </style>
</head>

<body>

<div class="cielo" aria-hidden="true">
    <div class="cielo-dia"></div>
    <div class="cielo-noche"></div>
    <div class="nubes"></div>
    <div class="estrellas"></div>
    <div class="astro"></div>
</div>

<div class="tarjeta">

    <div class="logo">
        <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo">
    </div>

    <div class="codigo">4<span>0</span>4</div>

    <h1>¡Ups! Esta página se quedó sin sol</h1>

    <p>La página que buscas no existe o fue movida.<br>
       Revisa la dirección o regresa al inicio.</p>

    <div class="botones">
        <a href="{{ url('/') }}" class="boton boton-principal">Ir al inicio</a>
        <a href="{{ url('/tienda') }}" class="boton boton-secundario">Ver tienda</a>
    </div>

</div>

</body>
</html>
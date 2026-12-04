<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas Frecuentes | SunGo</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #172b25;
            --muted: #62716b;
            --green: #28734f;
            --green-dark: #19543a;
            --line: #e0e7e2;
            --content-width: 1000px;
            --panel-background: rgba(10, 20, 28, 0.44);
        }

        * { box-sizing: border-box; }

        body {
            position: relative;
            isolation: isolate;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            color: var(--ink);
            background: linear-gradient(180deg,
                rgba(117, 198, 255, 0.96) 0%,
                rgba(244, 195, 92, 0.9) 28%,
                rgba(168, 126, 255, 0.72) 55%,
                rgba(19, 32, 89, 0.96) 78%,
                rgba(5, 15, 36, 1) 100%);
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
            background: url('https://unsplash.com') center 45% / cover no-repeat;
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


        .glass-panel {
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 16px;
            background: var(--panel-background);
            color: #fff;
            box-shadow: 0 16px 36px rgba(5, 14, 20, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        main {
            flex: 1;
            width: min(calc(100% - 36px), var(--content-width));
            margin: 0 auto;
            padding: 130px 0 60px;
        }

        .faq-hero {
            padding: 32px 36px;
            margin-bottom: 28px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #8fe0ae;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .faq-hero h1 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.1;
        }

        .faq-hero p {
            margin: 12px 0 0;
            color: rgba(255, 255, 255, 0.92);
            font-size: 1.02rem;
            line-height: 1.6;
        }

        .faq-list {
            display: grid;
            gap: 14px;
        }

        .faq-item {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--line);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 20px 24px;
            background: #ffffff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            text-align: left;
            font-family: inherit;
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--ink);
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .faq-question:hover {
            background: #f4f9f6;
            color: var(--green-dark);
        }

        .faq-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e8f5e9;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 700;
            flex-shrink: 0;
            transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
        }

        .faq-item.open .faq-icon {
            transform: rotate(45deg);
            background: var(--green);
            color: #fff;
        }

        .faq-answer {
            display: none;
            padding: 0 24px 20px;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.65;
            border-top: 1px solid #f0f4f1;
            padding-top: 14px;
        }

        .faq-item.open .faq-answer {
            display: block;
        }

        .faq-cta {
            margin-top: 32px;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .faq-cta p {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 600;
        }

        .btn-cta {
            display: inline-block;
            padding: 11px 22px;
            border-radius: 8px;
            background: #2eb25c;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.94rem;
            transition: background 0.18s ease;
        }

        .btn-cta:hover {
            background: var(--green-dark);
        }

        footer {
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

        .footer-contact {
            text-align: right;
            font-size: 0.95rem;
            line-height: 1.8;
            color: #d7d7d7;
        }

        @media (max-width: 640px) {
            main { padding-top: 105px; }
            .faq-hero { padding: 24px 20px; }
            .faq-question { padding: 16px 18px; font-size: 0.95rem; }
            .faq-answer { padding: 12px 18px 16px; }
            .footer-inner { flex-direction: column; text-align: center; }
            .footer-contact { text-align: center; }
        }
    </style>
</head>
<body>
        <div class="sky-effects" aria-hidden="true">
        <div class="sky-clouds"></div>
        <div class="sky-stars"></div>
        <div class="sky-celestial"></div>
    </div>

    @include('vistasparciales.navbar')

    <main>
        <div class="faq-hero glass-panel">
            <p class="eyebrow">Centro de ayuda</p>
            <h1>Preguntas frecuentes</h1>
            <p>Resolvemos tus dudas sobre funcionamiento, ahorro en tu recibo de CFE, instalación y mantenimiento de sistemas solares SunGo.</p>
        </div>

        <div class="faq-list">
            <div class="faq-item open">
                <button type="button" class="faq-question">
                    <span>¿Cuánto puedo ahorrar en mi recibo de CFE con paneles solares?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    Con un sistema fotovoltaico correctamente dimensionado para tu consumo, puedes reducir hasta un <strong>95%</strong> el monto de tu recibo bimestral de CFE, pagando únicamente el cargo mínimo por conexión a la red. Puedes usar nuestra <a href="{{ route('calculadora') }}" style="color: #28734f; font-weight: 600;">Calculadora Solar</a> para obtener un estimado al instante.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>¿Los paneles solares funcionan en días nublados o con lluvia?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    Sí. Los paneles fotovoltaicos trabajan con radiación solar, no únicamente con luz directa despejada. Aunque en días muy nublados su producción disminuye ligeramente, siguen generando energía durante el día y tu conexión bidireccional con CFE respalda el suministro eléctrico de tu hogar o negocio en todo momento.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>¿Necesito baterías para que funcione mi sistema solar?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    No es obligatorio. La mayoría de nuestros sistemas residenciales y comerciales están interconectados a la red de CFE mediante un medidor bidireccional: la energía extra que produces durante el día se abona a tu favor para compensar la que consumes por la noche. Si buscas respaldo ante apagones o vives en una zona sin red eléctrica, también contamos con baterías e inversores híbridos en nuestra tienda.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>¿Qué mantenimiento requieren los paneles solares y cuál es su vida útil?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    Los paneles solares tienen una vida útil superior a los <strong>25 años</strong> y requieren un mantenimiento mínimo: basta con limpiar la superficie con agua limpia cada 3 a 6 meses para retirar polvo, hojas o residuos y mantener su máxima eficiencia de captación.
                </div>
            </div>

                        <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>¿Ustedes realizan el trámite del medidor bidireccional ante CFE?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    Sí, en SunGo te acompañamos en todo el proceso: desde el cálculo y suministro de equipos hasta la instalación certificada y la gestión del contrato de interconexión con CFE en Mérida y todo Yucatán.
                </div>
            </div>
        </div>

        <div class="faq-cta glass-panel">
            <p>¿Tienes alguna otra duda sobre tu proyecto solar?</p>
            <a href="{{ route('contact') }}" class="btn-cta">Contáctanos ahora</a>
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <div>
                <p style="margin: 0; font-size: 1.15rem;">La energía del sol impulsa tu futuro</p>
            </div>
            <div class="footer-contact">
                Mérida, Yucatán.<br>
                WhatsApp: (999) 123-4567<br>
                Correo: atencion@sun.go.mx
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.faq-question').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.parentElement;
                item.classList.toggle('open');
            });
        });
    </script>
        <script>
        function cambiarCielo() {
            const scrollY = window.scrollY;
            const maxScroll = Math.max(window.innerHeight * 1.4, 500);
            const progreso = Math.min(scrollY / maxScroll, 1);
            const curva = 1 - Math.pow(1 - progreso, 3);
            const anochecer = Math.max(0, Math.min((curva - 0.28) / 0.72, 1));

            const rojoAstro = Math.round(255 - anochecer * 18);
            const verdeAstro = Math.round(207 + anochecer * 37);
            const azulAstro = Math.round(88 + anochecer * 167);
            const rojoResplandor = Math.round(255 - anochecer * 67);
            const verdeResplandor = Math.round(184 + anochecer * 35);
            const azulResplandor = Math.round(67 + anochecer * 188);

            document.body.style.setProperty('--orb-color', `rgb(${rojoAstro}, ${verdeAstro}, ${azulAstro})`);
            document.body.style.setProperty('--orb-glow', `rgba(${rojoResplandor}, ${verdeResplandor}, ${azulResplandor}, 0.72)`);
            document.body.style.setProperty('--moon-shadow-opacity', String(anochecer));
            document.body.style.setProperty('--moon-shadow-x', `${Math.round(140 - anochecer * 102)}%`);
            document.body.style.setProperty('--stars-opacity', String(Math.max(0, (anochecer - 0.24) / 0.76)));
            document.body.style.setProperty('--cloud-opacity', String(0.38 * (1 - anochecer)));
            document.body.style.setProperty('--orb-y', `${Math.round(curva * window.innerHeight * 0.16)}px`);

            document.body.style.background = `linear-gradient(180deg,
                rgba(${Math.round(117 + curva * 25)}, ${Math.round(198 - curva * 40)}, ${Math.round(255 - curva * 110)}, 0.98) 0%,
                rgba(${Math.round(244 - curva * 30)}, ${Math.round(195 - curva * 40)}, ${Math.round(92 - curva * 15)}, 0.92) 26%,
                rgba(${Math.round(168 - curva * 15)}, ${Math.round(126 + curva * 20)}, ${Math.round(255 - curva * 40)}, 0.75) 55%,
                rgba(${Math.round(20 + curva * 40)}, ${Math.round(32 + curva * 34)}, ${Math.round(90 + curva * 36)}, 0.96) 78%,
                rgba(${Math.round(4 + curva * 10)}, ${Math.round(10 + curva * 18)}, ${Math.round(24 + curva * 40)}, 1) 100%)`;
        }

        window.addEventListener('scroll', cambiarCielo, { passive: true });
        cambiarCielo();
    </script>

</body>
</html>

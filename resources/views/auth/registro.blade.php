<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | SunGo</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #e3f2fd);
            margin: 0;
            padding: 30px 15px;
        }

        .contenedor {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.10);
        }

        h1 {
            text-align: center;
            color: #16834b;
        }

        p {
            text-align: center;
            color: #666;
        }

        h2 {
            color: #16834b;
            font-size: 18px;
            margin-top: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #16834b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #116638;
        }

        .error {
            color: #b91c1c;
            margin-top: 5px;
            font-size: 14px;
        }

        .mensaje {
            padding: 12px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .enlace {
            text-align: center;
            margin-top: 20px;
        }

        .enlace a {
            color: #16834b;
            text-decoration: none;
            font-weight: bold;
        }

        /* ===== AGREGADO: ojito de contraseña ===== */
        .con-ojito {
            position: relative;
            margin-top: 7px;
        }

        .con-ojito input {
            margin-top: 0;
            padding-right: 44px;
        }

        .con-ojito .ojito {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            width: auto;
            margin: 0;
            padding: 4px;
            background: none;
            color: #777;
            display: flex;
            align-items: center;
        }

        .con-ojito .ojito:hover {
            background: none;
            color: #16834b;
        }

        .ojito svg {
            width: 20px;
            height: 20px;
        }

        /* ===== AGREGADO: aviso de contraseña ===== */
        .ayuda {
            display: block;
            margin-top: 5px;
            font-size: 13px;
            color: #777;
        }

        /* ===== AGREGADO: logo ===== */
        .logo {
            text-align: center;
        }

        .logo img {
            height: 140px;
            width: auto;
        }

        /* ===== AGREGADO: formulario horizontal en pantallas grandes ===== */
        @media (min-width: 901px) {
            body {
                padding: 15px;
            }

            .contenedor {
                max-width: 1100px;
                padding: 25px 40px;
            }

            h1 {
                margin: 0 0 5px;
            }

            .logo img {
                height: 100px;
            }

            p {
                margin: 0 0 10px;
            }

            .columnas {
                display: grid;
                grid-template-columns: 1fr 1fr;
                column-gap: 40px;
            }

            .columna h2 {
                margin-top: 10px;
                margin-bottom: 0;
            }

            .par {
                display: grid;
                grid-template-columns: 1fr 1fr;
                column-gap: 15px;
            }

            label {
                margin-top: 10px;
            }

            input, textarea {
                padding: 10px;
                margin-top: 5px;
            }

            .con-ojito {
                margin-top: 5px;
            }

            textarea {
                height: 62px;
            }

            button[type="submit"] {
                margin-top: 15px;
            }

            .enlace {
                margin-top: 12px;
            }
        }
        
        .contenedor {
            position: relative;
        }

        .regresar {
            position: absolute;
            top: 15px;
            left: 20px;
<<<<<<< HEAD
            color: #16834b;
=======
            color: #121e50;
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .regresar:hover {
            text-decoration: underline;
        }
                /* ===== AGREGADO: cielo de fondo ===== */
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

        .cielo-dia {
            background: linear-gradient(180deg,
                rgba(117, 198, 255, 0.96) 0%,
                rgba(244, 195, 92, 0.9) 28%,
                rgba(168, 126, 255, 0.72) 55%,
                rgba(19, 32, 89, 0.96) 78%,
                rgba(5, 15, 36, 1) 100%);
        }

        .nubes {
            background: url('https://images.unsplash.com/photo-1499346030926-9a72daac6c63?auto=format&fit=crop&w=1920&q=85') center 45% / cover no-repeat;
            opacity: 0.36;
            mix-blend-mode: soft-light;
        }

        .cielo .astro {
            inset: auto;
            position: absolute;
            top: 6vh;
            right: 2vw;
            width: 70px;
            aspect-ratio: 1;
            border-radius: 50%;
            background: #ffd15c;
            box-shadow: 0 0 42px rgba(255, 190, 72, 0.72);
        }
    </style>
</head>

<body>
    
<div class="cielo" aria-hidden="true">
    <div class="cielo-dia"></div>
    <div class="nubes"></div>
    <div class="astro"></div>
</div>

<div class="contenedor">

    <div class="logo">
            <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo">
    </div>

    <p>Regístrate para comprar nuestros productos solares.</p>

    @if ($errors->any())
        <div class="mensaje">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('registro.post') }}" method="POST">
        @csrf

        <div class="columnas">
        <div class="columna">

        <h2>Datos personales</h2>

        <div class="par">
        <div>
        <label>Nombre completo</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Ej. Juan Pérez López"
               required>
        </div>

        <div>
        <label>Correo electrónico</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Ej. correo@ejemplo.com"
               required>
        </div>
        </div>

        <div class="par">
        <div>
        <label>Contraseña</label>
        <div class="con-ojito">
        <input type="password" name="password"
               placeholder="Mínimo 8 caracteres"
               required minlength="8">
        <button type="button" class="ojito" aria-label="Mostrar contraseña"></button>
        </div>
        </div>

        <div>
        <label>Confirmar contraseña</label>
        <div class="con-ojito">
        <input type="password" name="password_confirmation"
               placeholder="Repite tu contraseña"
               required minlength="8">
        <button type="button" class="ojito" aria-label="Mostrar contraseña"></button>
        </div>
        </div>
        </div>
        <small class="ayuda">La contraseña debe tener mínimo 8 caracteres y combinar letras y números (alfanumérica).</small>

        <label>Teléfono</label>
        <input type="text" name="telefono"
               value="{{ old('telefono') }}"
               placeholder="Ej. 55 1234 5678"
               required>

        </div>

        <div class="columna">

        <h2>Dirección de envío</h2>

        <label>Dirección</label>
        <input type="text" name="direccion"
               value="{{ old('direccion') }}"
               placeholder="Calle y número"
               required>

        <div class="par">
        <div>
        <label>Colonia</label>
        <input type="text" name="colonia"
               value="{{ old('colonia') }}"
               placeholder="Ej. Centro"
               required>
        </div>

        <div>
        <label>Ciudad</label>
        <input type="text" name="ciudad"
               value="{{ old('ciudad') }}"
               placeholder="Ej. Guadalajara"
               required>
        </div>
        </div>

        <div class="par">
        <div>
        <label>Estado</label>
        <input type="text" name="estado"
               value="{{ old('estado') }}"
               placeholder="Ej. Jalisco"
               required>
        </div>

        <div>
        <label>Código postal</label>
        <input type="text" name="codigo_postal"
               value="{{ old('codigo_postal') }}"
               placeholder="Ej. 44100"
               required>
        </div>
        </div>

        <label>Referencias de domicilio (opcional)</label>
        <textarea name="referencias" rows="3"
                  placeholder="Ej. Entre calle Hidalgo y Morelos, portón negro">{{ old('referencias') }}</textarea>

        </div>
        </div>

        <button type="submit">Crear mi cuenta</button>

    </form>

    <div class="enlace">
        ¿Ya tienes cuenta?
        <a href="/login">Iniciar sesión</a>
    </div>

</div>


<script>
    const ojoAbierto = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    const ojoCerrado = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

    document.querySelectorAll('.ojito').forEach(function (boton) {
        boton.innerHTML = ojoAbierto;

        boton.addEventListener('click', function () {
            const campo = boton.previousElementSibling;
            const oculto = campo.type === 'password';

            campo.type = oculto ? 'text' : 'password';
            boton.innerHTML = oculto ? ojoCerrado : ojoAbierto;
            boton.setAttribute('aria-label', oculto ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    });
</script>

</body>
</html>
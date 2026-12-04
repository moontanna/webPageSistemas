<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | SunGo</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #d4edda);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login {
            background: white;
            width: 380px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        h1 {
            text-align: center;
            color: #16834b;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
<<<<<<< HEAD
            background: #16834b;
=======
            background: #161d83;
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
<<<<<<< HEAD
            background: #106638;
=======
            background: #2d1066;
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
        }

        .mensaje {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 7px;
            text-align: center;
            background: #d4edda;
<<<<<<< HEAD
            color: #155724;
=======
            color: #1f1557;
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
        }

        .error {
            color: #b00020;
            margin-bottom: 15px;
        }

        .crear-cuenta {
            text-align: center;
            margin-top: 20px;
        }

        .crear-cuenta a {
<<<<<<< HEAD
            color: #16834b;
=======
            color: #1f1683;
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
            text-decoration: none;
            font-weight: bold;
        }

        .crear-cuenta a:hover {
            text-decoration: underline;
        }
                .logo {
            text-align: center;
        }

        .logo img {
            height: 120px;
            width: auto;
        }
      
        .login {
            position: relative;
        }

        .regresar {
            position: absolute;
            top: 15px;
            left: 20px;
<<<<<<< HEAD
            color: #16834b;
=======
            color: #311683;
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
            top: 13vh;
            right: 16vw;
            width: clamp(66px, 8vw, 100px);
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

<div class="login">
    <a href="{{ route('vista_inicio') }}" class="regresar">Regresar</a>
       <div class="logo">
        <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo">
    </div>
    <p>Inicia sesión en tu cuenta</p>

    @if(session('success'))
        <div class="mensaje">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
        <label for="email">Correo electrónico</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label for="password">Contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <button type="submit">Iniciar sesión</button>
    </form>

    <div class="crear-cuenta">
        ¿No tienes cuenta?<br>
        <a href="{{ route('registro') }}">Crear cuenta</a>
    </div>

</div>
<!-- AGREGADO: reCAPTCHA v3 -->
<<<<<<< HEAD
=======

>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
    const formulario = document.querySelector('form');

    formulario.addEventListener('submit', function (e) {
        e.preventDefault();

        grecaptcha.ready(function () {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'login' })
                .then(function (token) {
                    document.getElementById('g-recaptcha-response').value = token;
                    formulario.submit();
                });
        });
    });
</script>
<<<<<<< HEAD

=======
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
</body>

</html>
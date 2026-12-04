
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Administrador | SunGo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #eaf5ed;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }

    .login {
        background: white;
        padding: 35px;
        border-radius: 15px;
        width: 340px;
        box-shadow: 0 4px 15px #0002;
    }

    h2 {
        color: #16834b;
        text-align: center;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 7px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #16834b;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    /* NUEVOS ESTILOS */
    .login form {
        display: flex;
        flex-direction: column;
    }

    .login form button {
        margin-bottom: 15px;
    }

    .crear-cuenta {
        text-align: center;
        margin-top: 10px;
    }

    .crear-cuenta a {
        color: #16834b;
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
        color: #16834b;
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
    <h3>Inicio de sesión</h3>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('administrador.login.post') }}">
        @csrf
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

        <label>Correo electrónico</label>
        <input type="email" name="email"
               placeholder="Correo electrónico"
               value="{{ old('email') }}" required>

        <label>Contraseña</label>
        <input type="password" name="password"
               placeholder="Contraseña" required>

        <button type="submit">Iniciar sesión</button>
    </form>

    <div class="crear-cuenta">
        ¿No tienes cuenta?<br>
        <a href="{{ route('registro') }}">
            Crear cuenta
        </a>
    </div>
</div>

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
</body>
</html>

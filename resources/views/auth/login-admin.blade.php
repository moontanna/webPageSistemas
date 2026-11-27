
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

</style>
</head>
<body>

<div class="login">
    <h2>SunGo</h2>
    <h3>Inicio de sesión</h3>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('administrador.login.post') }}">
        @csrf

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
</body>
</html>

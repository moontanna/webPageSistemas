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
            background: #16834b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #106638;
        }

        .mensaje {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 7px;
            text-align: center;
            background: #d4edda;
            color: #155724;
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

    <h1>SunGo</h1>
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

</body>
</html>
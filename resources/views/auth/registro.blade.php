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
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Crear cuenta SunGo</h1>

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

        <h2>Datos personales</h2>

        <label>Nombre completo</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               required>

        <label>Correo electrónico</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               required>

        <label>Contraseña</label>
        <input type="password" name="password"
               required minlength="8">

        <label>Confirmar contraseña</label>
        <input type="password" name="password_confirmation"
               required minlength="8">

        <label>Teléfono</label>
        <input type="text" name="telefono"
               value="{{ old('telefono') }}"
               required>

        <h2>Dirección de envío</h2>

        <label>Dirección</label>
        <input type="text" name="direccion"
               value="{{ old('direccion') }}"
               placeholder="Calle y número"
               required>

        <label>Colonia</label>
        <input type="text" name="colonia"
               value="{{ old('colonia') }}"
               required>

        <label>Ciudad</label>
        <input type="text" name="ciudad"
               value="{{ old('ciudad') }}"
               required>

        <label>Estado</label>
        <input type="text" name="estado"
               value="{{ old('estado') }}"
               required>

        <label>Código postal</label>
        <input type="text" name="codigo_postal"
               value="{{ old('codigo_postal') }}"
               required>

        <label>Referencias de domicilio (opcional)</label>
        <textarea name="referencias" rows="3">{{ old('referencias') }}</textarea>

        <button type="submit">Crear mi cuenta</button>

    </form>

    <div class="enlace">
        ¿Ya tienes cuenta?
        <a href="/login">Iniciar sesión</a>
    </div>

</div>

</body>
</html>

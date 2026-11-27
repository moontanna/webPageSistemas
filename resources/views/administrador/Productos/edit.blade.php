
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar producto | SunGo</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f5f1;
            padding: 30px;
        }

        h1 {
            color: #16834b;
            text-align: center;
        }

        .formulario {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        button {
            background: #16834b;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }

        button:hover {
            background: #106638;
        }

        .cancelar {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #555;
            text-decoration: none;
        }

        .imagen-actual {
            max-width: 180px;
            display: block;
            margin-top: 10px;
            border-radius: 8px;
        }

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <h1>Modificar producto</h1>

    <div class="formulario">

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('administrador.productos.update', $producto->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label>Categoria</label>

            <select name="id_categoria" required>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}"
                        {{ old('id_categoria', $producto->id_categoria) == $categoria->id_categoria ? 'selected' : '' }}>
                        {{ $categoria->id_categoria }}
                    </option>
                @endforeach
            </select>

            <label>Nombre del producto</label>

            <input type="text"
                   name="nombre"
                   value="{{ old('nombre', $producto->nombre) }}"
                   required>

            <label>Descripcion</label>

            <textarea name="descripcion" rows="4">{{ old('descripcion', $producto->descripcion) }}</textarea>

            <label>Precio</label>

            <input type="number"
                   name="precio"
                   step="0.01"
                   min="0"
                   value="{{ old('precio', $producto->precio) }}"
                   required>

            <label>Cantidad disponible</label>

            <input type="number"
                   name="cantidad_disponible"
                   min="0"
                   value="{{ old('cantidad_disponible', $producto->cantidad_disponible) }}"
                   required>

            <label>Imagen actual</label>

            @if ($producto->ruta)
                <img src="{{ asset($producto->ruta) }}"
                     alt="Imagen del producto"
                     class="imagen-actual">
            @else
                <p>No hay imagen registrada.</p>
            @endif

            <label>Seleccionar nueva imagen (opcional)</label>

            <input type="file"
                   name="imagen"
                   accept="image/jpeg,image/png,image/webp">

            <button type="submit">Guardar cambios</button>

            <a href="{{ route('administrador.productos') }}"
               class="cancelar">
                Cancelar y regresar
            </a>

        </form>

    </div>

</body>
</html>
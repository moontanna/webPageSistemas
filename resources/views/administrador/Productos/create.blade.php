```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar producto | SunGo</title>
</head>
<body>

    <h1>Agregar producto SunGo</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('administrador.productos.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Categoría:</label>

        <select name="id_categoria" required>
            <option value="">Selecciona una categoría</option>

            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id_categoria }}"
                    {{ old('id_categoria') == $categoria->id_categoria ? 'selected' : '' }}>
                    Categoría {{ $categoria->id_categoria }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Nombre:</label>
        <input type="text"
               name="nombre"
               maxlength="100"
               value="{{ old('nombre') }}"
               required>

        <br><br>

        <label>Descripción:</label>
        <textarea name="descripcion">{{ old('descripcion') }}</textarea>

        <br><br>

        <label>Precio:</label>
        <input type="number"
               name="precio"
               step="0.01"
               min="0"
               value="{{ old('precio') }}"
               required>

        <br><br>

        <label>Cantidad disponible:</label>
        <input type="number"
               name="cantidad_disponible"
               min="0"
               step="1"
               value="{{ old('cantidad_disponible') }}"
               required>

        <br><br>

        <label>Imagen del producto:</label>
        <input type="file"
               name="imagen"
               accept="image/jpeg,image/png,image/webp"
               required>

        <br><br>

        <button type="submit">Guardar producto</button>

        <a href="{{ route('administrador.productos') }}">Cancelar</a>

    </form>

</body>
</html>
```

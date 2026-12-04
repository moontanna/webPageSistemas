
@extends('administrador.layout')

@section('titulo', 'Modificar producto | SunGo')

@push('css')
<style>
    .titulo-formulario {
        color: #16834b;
        margin-bottom: 10px;
    }

    .descripcion-formulario {
        color: #666;
        margin-bottom: 25px;
    }

    .formulario-producto {
        max-width: 750px;
        margin: 20px auto;
        padding: 25px;
        background: #f9fbf9;
        border: 1px solid #e1e8e2;
        border-radius: 12px;
    }

    .campo {
        margin-bottom: 20px;
    }

    .campo label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
    }

    .campo input,
    .campo select,
    .campo textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        box-sizing: border-box;
    }

    .campo textarea {
        min-height: 110px;
        resize: vertical;
    }

    .campo input:focus,
    .campo select:focus,
    .campo textarea:focus {
        outline: none;
        border-color: #16834b;
        box-shadow: 0 0 4px #16834b55;
    }

    .imagen-actual {
        display: block;
        max-width: 180px;
        max-height: 160px;
        object-fit: contain;
        margin-top: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 8px;
        background: white;
    }

    .nota {
        color: #777;
        font-size: 13px;
        margin-top: 5px;
    }

    .botones {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .btn-guardar {
        background: #16834b;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-guardar:hover {
        background: #106638;
    }

    .btn-cancelar {
        background: #6c757d;
        color: white;
        text-decoration: none;
        padding: 11px 20px;
        border-radius: 6px;
    }

    .errores {
        background: #f8d7da;
        color: #842029;
        padding: 15px 30px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('contenido')

    <h2 class="titulo-formulario">Modificar producto SunGo</h2>

    <p class="descripcion-formulario">
        Modifica la información del producto seleccionado.
    </p>

    @if ($errors->any())
        <div class="errores">
            <strong>Revisa los siguientes errores:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('administrador.productos.update', $producto->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="formulario-producto">

        @csrf
        @method('PUT')

        <div class="campo">
            <label for="id_categoria">Categoría:</label>

            <select name="id_categoria" id="id_categoria" required>
                <option value="">Selecciona una categoría</option>

                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}"
                        {{ old('id_categoria', $producto->id_categoria) == $categoria->id_categoria ? 'selected' : '' }}>
                        Categoría {{ $categoria->id_categoria }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="nombre">Nombre del producto:</label>

            <input type="text"
                   id="nombre"
                   name="nombre"
                   maxlength="100"
                   value="{{ old('nombre', $producto->nombre) }}"
                   required>
        </div>

        <div class="campo">
            <label for="descripcion">Descripción:</label>

            <textarea id="descripcion"
                      name="descripcion">{{ old('descripcion', $producto->descripcion) }}</textarea>
        </div>

        <div class="campo">
            <label for="precio">Precio:</label>

            <input type="number"
                   id="precio"
                   name="precio"
                   step="0.01"
                   min="0"
                   value="{{ old('precio', $producto->precio) }}"
                   required>
        </div>

        <div class="campo">
            <label for="cantidad_disponible">Cantidad disponible:</label>

            <input type="number"
                   id="cantidad_disponible"
                   name="cantidad_disponible"
                   min="0"
                   step="1"
                   value="{{ old('cantidad_disponible', $producto->cantidad_disponible) }}"
                   required>
        </div>

        <div class="campo">
            <label>Imagen actual:</label>

            @if ($producto->ruta)
                <img src="{{ asset($producto->ruta) }}"
                     alt="Imagen de {{ $producto->nombre }}"
                     class="imagen-actual">
            @else
                <p>No hay imagen registrada.</p>
            @endif
        </div>

        <div class="campo">
            <label for="imagen">Seleccionar nueva imagen (opcional):</label>

            <input type="file"
                   id="imagen"
                   name="imagen"
                   accept="image/jpeg,image/png,image/webp">

            <p class="nota">
                Si no seleccionas otra imagen, se conservará la actual.
            </p>
        </div>

        <div class="botones">
            <button type="submit" class="btn-guardar">
                Actualizar producto
            </button>

            <a href="{{ route('administrador.productos') }}"
               class="btn-cancelar">
                Cancelar
            </a>
        </div>

    </form>

@endsection

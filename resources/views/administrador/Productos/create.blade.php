
@extends('administrador.layout')

@section('titulo', 'Agregar producto | SunGo')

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

    .nota {
        color: #777;
        font-size: 13px;
        margin-top: 5px;
    }
</style>
@endpush

@section('contenido')

    <h2 class="titulo-formulario">Agregar producto SunGo</h2>

    <p class="descripcion-formulario">
        Completa los siguientes campos para registrar un nuevo producto.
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

    <form action="{{ route('administrador.productos.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="formulario-producto">

        @csrf

        <div class="campo">
            <label for="id_categoria">Categoría:</label>

            <select name="id_categoria" id="id_categoria" required>
                <option value="">Selecciona una categoría</option>

                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}"
                        {{ old('id_categoria') == $categoria->id_categoria ? 'selected' : '' }}>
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
                   value="{{ old('nombre') }}"
                   placeholder="Escribe el nombre del producto"
                   required>
        </div>

        <div class="campo">
            <label for="descripcion">Descripción:</label>

            <textarea id="descripcion"
                      name="descripcion"
                      placeholder="Describe el producto">{{ old('descripcion') }}</textarea>
        </div>

        <div class="campo">
            <label for="precio">Precio:</label>

            <input type="number"
                   id="precio"
                   name="precio"
                   step="0.01"
                   min="0"
                   value="{{ old('precio') }}"
                   placeholder="0.00"
                   required>
        </div>

        <div class="campo">
            <label for="cantidad_disponible">Cantidad disponible:</label>

            <input type="number"
                   id="cantidad_disponible"
                   name="cantidad_disponible"
                   min="0"
                   step="1"
                   value="{{ old('cantidad_disponible') }}"
                   placeholder="Cantidad de productos"
                   required>
        </div>

        <div class="campo">
            <label for="imagen">Imagen del producto:</label>

            <input type="file"
                   id="imagen"
                   name="imagen"
                   accept="image/jpeg,image/png,image/webp"
                   required>

            <p class="nota">Formatos permitidos: JPG, PNG y WEBP.</p>
        </div>

        <div class="botones">
            <button type="submit" class="btn-guardar">
                Guardar producto
            </button>

            <a href="{{ route('administrador.productos') }}"
               class="btn-cancelar">
                Cancelar
            </a>
        </div>

    </form>

@endsection

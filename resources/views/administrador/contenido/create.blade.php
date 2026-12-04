
@extends('administrador.layout')

@section('titulo', 'Agregar contenido | SunGo')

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

    .formulario-contenido {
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
        min-height: 150px;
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
</style>
@endpush

@section('contenido')

    <h2 class="titulo-formulario">Agregar contenido SunGo</h2>

    <p class="descripcion-formulario">
        Completa los siguientes campos para registrar contenido en una sección.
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

    <form action="{{ route('administrador.contenido.store') }}"
          method="POST"
          class="formulario-contenido">

        @csrf

        <div class="campo">
            <label for="id_seccion">Selecciona una sección:</label>

            <select name="id_seccion" id="id_seccion" required>
                <option value="">Selecciona una sección</option>

                @foreach($secciones as $seccion)
                    <option value="{{ $seccion->id_secciones }}"
                        {{ old('id_seccion') == $seccion->id_secciones ? 'selected' : '' }}>
                        {{ $seccion->nombre_secciones }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="contenido">Contenido:</label>

            <textarea id="contenido"
                      name="contenido"
                      placeholder="Escribe aquí el contenido de la sección..."
                      required>{{ old('contenido') }}</textarea>
        </div>

        <div class="botones">
            <button type="submit" class="btn-guardar">
                Guardar contenido
            </button>

            <a href="{{ route('administrador.contenido') }}"
               class="btn-cancelar">
                Cancelar
            </a>
        </div>

    </form>

@endsection


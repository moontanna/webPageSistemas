
@extends('administrador.layout')

@section('titulopagina', 'Editar perfil | SunGo')

@section('contenido')

<style>
    .editar-contenedor {
        background: linear-gradient(135deg, #dff5ff, #e8f4ff, #d9f0e5);
        min-height: 85vh;
        padding: 35px 20px;
        border-radius: 15px;
    }

    .editar-card {
        max-width: 650px;
        margin: auto;
        background: white;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 5px 20px #0002;
    }

    .editar-card h2 {
        color: #16834b;
        text-align: center;
        margin-bottom: 25px;
    }

    .editar-card label {
        font-weight: 600;
        margin-bottom: 8px;
    }

    .editar-card .form-control {
        padding: 12px;
        border-radius: 8px;
    }

    .btn-guardar {
        background: #16834b;
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 8px;
    }

    .btn-guardar:hover {
        background: #106638;
    }

    .btn-cancelar {
        background: #6c757d;
        color: white;
        padding: 12px 22px;
        border-radius: 8px;
        text-decoration: none;
    }
</style>

<div class="editar-contenedor">

    <div class="editar-card">

        <h2>
            <i class="fa-solid fa-user-pen"></i>
            Editar mi perfil
        </h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('administrador.perfil.actualizar') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nombre completo</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', auth()->user()->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Correo electrónico</label>
                <input type="email"
                       class="form-control"
                       value="{{ auth()->user()->email }}"
                       disabled>
                <small class="text-muted">
                    El correo no se puede modificar desde aquí.
                </small>
            </div>

            <hr>

            <h5 class="mb-3">Cambiar contraseña</h5>

            <div class="mb-3">
                <label>Nueva contraseña</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Nueva contraseña">
            </div>

            <div class="mb-4">
                <label>Confirmar nueva contraseña</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Confirma tu contraseña">
            </div>

            <div class="d-flex justify-content-between flex-wrap gap-2">

                <a href="{{ route('administrador.perfil') }}"
                   class="btn-cancelar">
                    <i class="fa-solid fa-arrow-left"></i>
                    Cancelar
                </a>

                <button type="submit" class="btn-guardar">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

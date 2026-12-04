
@extends('administrador.layout')

@section('titulopagina', 'Mi perfil | SunGo')

@section('contenido')

<style>
    .perfil-contenedor {
        background: linear-gradient(135deg, #dff5ff, #e8f4ff, #d9f0e5);
        min-height: 85vh;
        padding: 35px 20px;
        border-radius: 15px;
    }

    .perfil {
        max-width: 750px;
        margin: auto;
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 5px 20px #0002;
    }

    .perfil-foto {
        width: 115px;
        height: 115px;
        background: linear-gradient(135deg, #16834b, #24a96a);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
        margin: 0 auto 18px;
        border: 5px solid #e4f5eb;
    }

    .perfil h2 {
        color: #263746;
        font-weight: 700;
    }

    .perfil h3 {
        color: #16834b;
        font-weight: 600;
    }

    .rol {
        display: inline-block;
        background: #e2f5e9;
        color: #16834b;
        padding: 7px 18px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .dato {
        padding: 17px;
        border-bottom: 1px solid #eee;
        color: #555;
    }

    .dato strong {
        color: #16834b;
        display: inline-block;
        min-width: 180px;
    }

    .btn-regresar {
        background: #16834b;
        color: white;
        padding: 12px 22px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        margin-top: 25px;
        transition: .3s;
    }

    .btn-regresar:hover {
        background: #106638;
        color: white;
    }

    @media(max-width: 576px) {
        .perfil {
            padding: 22px 15px;
        }

        .dato strong {
            display: block;
            margin-bottom: 5px;
        }
    }
</style>

<div class="perfil-contenedor">

    <div class="perfil">

        <h2 class="text-center mb-4">Mi perfil</h2>

        <div class="perfil-foto">
            <i class="fa-solid fa-user"></i>
        </div>

        <h3 class="text-center">
            {{ auth()->user()->name }}
        </h3>

        <div class="text-center mb-4">
            <span class="rol">
                <i class="fa-solid fa-shield-halved"></i>
                Administrador de SunGo
            </span>
        </div>

        <div class="dato">
            <strong><i class="fa-solid fa-user me-2"></i>Nombre:</strong>
            {{ auth()->user()->name }}
        </div>

        <div class="dato">
            <strong><i class="fa-solid fa-envelope me-2"></i>Correo electrónico:</strong>
            {{ auth()->user()->email }}
        </div>

        <div class="dato">
            <strong><i class="fa-solid fa-user-shield me-2"></i>Rol:</strong>
            {{ auth()->user()->rol }}
        </div>

        <div class="dato">
            <strong><i class="fa-solid fa-calendar me-2"></i>Fecha de registro:</strong>
            {{ auth()->user()->created_at?->format('d/m/Y') ?? 'No disponible' }}
        </div>

        <div class="text-center">
            <a href="{{ route('administrador.dashboard') }}" class="btn-regresar">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Regresar al panel
            </a>
        </div>

    </div>

</div>

@endsection

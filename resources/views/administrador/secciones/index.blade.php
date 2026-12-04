
<<<<<<< HEAD
<h1>Administrar secciones SunGo</h1>

<a href="{{ route('administrador.secciones.create') }}">
    Agregar sección
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre de sección</th>
            <th>Estado</th>
            <th>Fecha de creación</th>
            <th>Usuario</th>
        </tr>
    </thead>

    <tbody>
        @forelse($secciones as $seccion)
            <tr>
                <td>{{ $seccion->id_secciones }}</td>
                <td>{{ $seccion->nombre_secciones }}</td>
                <td>{{ $seccion->status ? 'Activo' : 'Inactivo' }}</td>
                <td>{{ $seccion->fecha_creacion }}</td>
                <td>{{ $seccion->usuario_creacion }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay secciones registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('administrador.dashboard') }}">Volver al panel</a>
=======
@extends('administrador.layout')

@section('titulo', 'Administrar secciones | SunGo')

@push('css')
<style>
    .titulo-secciones {
        color: #16834b;
        margin-bottom: 10px;
    }

    .tabla-contenedor {
        width: 100%;
        overflow-x: auto;
        margin-top: 25px;
    }

    .tabla-secciones {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        background: white;
    }

    .tabla-secciones th,
    .tabla-secciones td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .tabla-secciones th {
        background: #16834b;
        color: white;
    }

    .btn-agregar {
        display: inline-block;
        background: #16834b;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 15px;
    }

    .btn-agregar:hover {
        background: #106638;
        color: white;
    }

    .estado-activo {
        color: #16834b;
        font-weight: bold;
    }

    .estado-inactivo {
        color: #dc3545;
        font-weight: bold;
    }
</style>
@endpush

@section('contenido')

    <h2 class="titulo-secciones">Administrar secciones SunGo</h2>

    <p>Consulta las secciones registradas en tu página.</p>

    <a href="{{ route('administrador.secciones.create') }}"
       class="btn-agregar">
        + Agregar sección
    </a>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="tabla-contenedor">

        <table class="tabla-secciones">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de sección</th>
                    <th>Estado</th>
                    <th>Fecha de creación</th>
                    <th>Usuario</th>
                </tr>
            </thead>

            <tbody>
                @forelse($secciones as $seccion)
                    <tr>
                        <td>{{ $seccion->id_secciones }}</td>

                        <td>{{ $seccion->nombre_secciones }}</td>

                        <td>
                            @if($seccion->status)
                                <span class="estado-activo">Activo</span>
                            @else
                                <span class="estado-inactivo">Inactivo</span>
                            @endif
                        </td>

                        <td>{{ $seccion->fecha_creacion }}</td>

                        <td>{{ $seccion->usuario_creacion }}</td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5">
                            No hay secciones registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44

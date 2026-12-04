
<<<<<<< HEAD
<h1>Administrar contenido SunGo</h1>

<a href="{{ route('administrador.contenido.create') }}">
    Agregar contenido
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Sección</th>
            <th>Contenido</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Usuario</th>
        </tr>
    </thead>

    <tbody>
        @forelse($contenidos as $item)
            <tr>
                <td>{{ $item->id_contenido }}</td>
                <td>{{ $item->nombre_secciones }}</td>
                <td>{{ $item->contenido }}</td>
                <td>{{ $item->status ? 'Activo' : 'Inactivo' }}</td>
                <td>{{ $item->fecha_creacion }}</td>
                <td>{{ $item->usuario }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No hay contenidos registrados.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('administrador.dashboard') }}">Volver al panel</a>
=======
@extends('administrador.layout')

@section('titulo', 'Administrar contenido | SunGo')

@push('css')
<style>
    .titulo-contenido {
        color: #16834b;
        margin-bottom: 10px;
    }

    .tabla-contenedor {
        width: 100%;
        overflow-x: auto;
        margin-top: 25px;
    }

    .tabla-contenido {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        background: white;
    }

    .tabla-contenido th,
    .tabla-contenido td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .tabla-contenido th {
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

    .texto-contenido {
        max-width: 350px;
        overflow-wrap: anywhere;
    }
</style>
@endpush

@section('contenido')

    <h2 class="titulo-contenido">Administrar contenido SunGo</h2>

    <p>Consulta y administra el contenido de las secciones de tu tienda.</p>

    <a href="{{ route('administrador.contenido.create') }}"
       class="btn-agregar">
        + Agregar contenido
    </a>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="tabla-contenedor">

        <table class="tabla-contenido">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sección</th>
                    <th>Contenido</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Usuario</th>
                </tr>
            </thead>

            <tbody>
                @forelse($contenidos as $item)
                    <tr>
                        <td>{{ $item->id_contenido }}</td>

                        <td>{{ $item->nombre_secciones }}</td>

                        <td class="texto-contenido">
                            {{ $item->contenido }}
                        </td>

                        <td>
                            @if($item->status)
                                <span class="estado-activo">Activo</span>
                            @else
                                <span class="estado-inactivo">Inactivo</span>
                            @endif
                        </td>

                        <td>{{ $item->fecha_creacion }}</td>

                        <td>{{ $item->usuario }}</td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6">
                            No hay contenidos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44

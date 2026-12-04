<<<<<<< HEAD
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | SunGo</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f5f1;
            padding: 30px;
        }

        h1 {
            color: #16834b;
        }

        /* Botón regresar al panel */
        .btn-regresar {
            display: inline-block;
            background: #16834b;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .btn-regresar:hover {
            background: #106638;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #16834b;
            color: white;
        }

        img {
            width: 80px;
            height: 70px;
            object-fit: contain;
        }

        button {
            cursor: pointer;
            padding: 6px 10px;
        }

        .btn-modificar {
            background: #ffc107;
            color: black;
            text-decoration: none;
            padding: 7px 10px;
            border-radius: 4px;
        }

        .btn-eliminar {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
        }

        .acciones {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .mensaje {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <!-- Regresar al panel principal -->
    <a href="{{ route('administrador.dashboard') }}" class="btn-regresar">
        ← Volver al panel
    </a>

    <h1>Administración de productos SunGo</h1>

    <p>Productos registrados en la tienda.</p>

    @if(session('success'))
        <p class="mensaje">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>

                    <td>{{ $producto->nombre }}</td>

                    <td>{{ $producto->descripcion }}</td>

                    <td>
                        @if($producto->ruta)
                            <img src="{{ asset($producto->ruta) }}"
                                 alt="{{ $producto->nombre }}">
                        @else
                            Sin imagen
                        @endif
                    </td>

                    <td>
                        <div class="acciones">

                            <a href="{{ route('administrador.productos.edit', $producto->id) }}"
                               class="btn-modificar">
                                Modificar
                            </a>

                            <form action="{{ route('administrador.productos.destroy', $producto->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn-eliminar"
                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                    Eliminar
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5">No hay productos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
=======

@extends('administrador.layout')

@section('titulo', 'Consultar productos | SunGo')

@push('css')
<style>
    .titulo-productos {
        color: #16834b;
        margin-bottom: 10px;
    }

    .tabla-contenedor {
        width: 100%;
        overflow-x: auto;
        margin-top: 25px;
    }

    .tabla-productos {
        width: 100%;
        min-width: 650px;
        background: white;
        border-collapse: collapse;
    }

    .tabla-productos th,
    .tabla-productos td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .tabla-productos th {
        background: #16834b;
        color: white;
    }

    .tabla-productos img {
        width: 80px;
        height: 70px;
        object-fit: contain;
    }

    .btn-modificar {
        display: inline-block;
        background: #ffc107;
        color: black;
        text-decoration: none;
        padding: 7px 10px;
        border-radius: 4px;
    }

    .btn-eliminar {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 7px 10px;
        cursor: pointer;
    }

    .acciones {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .mensaje {
        color: #16834b;
        margin: 15px 0;
    }
</style>
@endpush

@section('contenido')

    <h2 class="titulo-productos">Administración de productos SunGo</h2>

    <p>Productos registrados en la tienda.</p>

    <a href="{{ route('administrador.productos.create') }}"
       class="btn btn-success mb-3">
        + Agregar producto
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="tabla-contenedor">
        <table class="tabla-productos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>

                        <td>{{ $producto->nombre }}</td>

                        <td>{{ $producto->descripcion }}</td>

                        <td>
                            @if($producto->ruta)
                                <img src="{{ asset($producto->ruta) }}"
                                     alt="{{ $producto->nombre }}">
                            @else
                                Sin imagen
                            @endif
                        </td>

                        <td>
                            <div class="acciones">

                                <a href="{{ route('administrador.productos.edit', $producto->id) }}"
                                   class="btn-modificar">
                                    Modificar
                                </a>

                                <form action="{{ route('administrador.productos.destroy', $producto->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-eliminar">
                                        Eliminar
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44


<<<<<<< HEAD
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador | SunGo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f5f1;
            margin: 0;
        }

        header {
            background: #16834b;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        main {
            padding: 30px;
        }

        .opciones {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 230px;
            box-shadow: 0 3px 10px #0002;
        }

        a {
            display: inline-block;
            background: #16834b;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
        }

        button {
            background: #b42318;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<header>
    <h2>SunGo | Administrador</h2>

    <form method="POST" action="{{ route('administrador.logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</header>

<main>
    <h2>Bienvenido, {{ auth()->user()->name }}</h2>
    <p>Panel de administración de la tienda SunGo.</p>

    <div class="opciones">



    <div class="card">
        <h3>Agregar productos</h3>
        <p>Registra nuevos productos solares.</p>
        <a href="{{ route('administrador.productos.create') }}">
            Agregar
        </a>
    </div>

    <div class="card">
        <h3>Modificar productos</h3>
        <p>Actualiza la información de los productos.</p>
        <a href="{{ route('administrador.productos') }}">
            Modificar
        </a>
    </div>

    <div class="card">
        <h3>Consultar productos</h3>
        <p>Visualiza los productos registrados.</p>
       <a href="{{ route('administrador.productos') }}">Consultar</a>
    </div>

</div>

<div class="card">
    <h3>Administrar secciones</h3>
    <p>Gestiona Sobre nosotros, Misión, Visión y objetivos.</p>
    <a href="{{ route('administrador.secciones') }}">Administrar</a>
</div>

<div class="card">
    <h3>Administrar contenido</h3>
    <p>Registra y consulta la información de cada sección.</p>
    <a href="{{ route('administrador.contenido') }}">Administrar</a>
</div>
=======
@extends('administrador.layout')

@section('titulo', 'Inicio | SunGo')

@section('contenido')

    <h2>Bienvenido, {{ auth()->user()->name }}</h2>

    <p>Panel de administración de la tienda SunGo.</p>

    <hr>

    <h3>Selecciona una opción del menú</h3>

    <p>
        Desde aquí puedes administrar los productos,
        las secciones y el contenido de tu tienda.
    </p>

@endsection
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44

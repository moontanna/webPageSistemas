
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

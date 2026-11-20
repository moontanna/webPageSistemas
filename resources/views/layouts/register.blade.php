@extends('layouts.auth')

@section('title', 'Crear cuenta')

@section('content')
    <h1>Crear cuenta</h1>
    <p class="auth-subtitle">Regístrate para empezar con SunGo.</p>

    <form action="{{ route('register.store') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-field">
            <label for="name">Nombre</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        </div>

        <button class="auth-button" type="submit">Crear cuenta</button>
    </form>

    <p class="auth-switch">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p>
    <a class="auth-home-link" href="{{ route('vista_inicio') }}">Volver a SunGo</a>
@endsection

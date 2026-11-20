@extends('layouts.auth')

@section('title', 'Iniciar sesión')

@section('content')
    <h1>Iniciar sesión</h1>
    <p class="auth-subtitle">Accede a tu cuenta SunGo.</p>

    <form action="{{ route('login.store') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-field">
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="remember-field" for="remember">
            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
            Recordarme
        </label>

        <button class="auth-button" type="submit">Iniciar sesión</button>
    </form>

    <p class="auth-switch">¿Aún no tienes cuenta? <a href="{{ route('register') }}">Crear una cuenta</a></p>
    <a class="auth-home-link" href="{{ route('vista_inicio') }}">Volver a SunGo</a>
@endsection
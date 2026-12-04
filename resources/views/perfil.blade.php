<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil | SunGo</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #172b25;
            --muted: #62716b;
            --green: #28734f;
            --green-dark: #19543a;
            --line: #e0e7e2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg,
                rgba(117, 198, 255, 0.96) 0%,
                rgba(244, 195, 92, 0.9) 28%,
                rgba(168, 126, 255, 0.72) 55%,
                rgba(19, 32, 89, 0.96) 78%,
                rgba(5, 15, 36, 1) 100%);
            padding: 76px 18px 16px;
        }

        .sky-effects, .sky-clouds {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
        }

        .sky-clouds {
            background: url('https://unsplash.com') center 45% / cover no-repeat;
            opacity: 0.36;
            mix-blend-mode: soft-light;
        }

        .store-header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 50;
            border-bottom: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
        }

        .header-inner {
            width: 100%;
            height: 62px;
            padding: 0 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand img {
            display: block;
            width: 60px;
            height: 66px;
            object-fit: contain;
        }

        .back-link {
            padding: 7px 14px;
            border-radius: 6px;
            background: var(--green);
            color: #fff;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .back-link:hover { background: var(--green-dark); }

        .profile-card {
            width: 100%;
            max-width: 1040px;
            background: #fff;
            border-radius: 14px;
            padding: 20px 28px;
            box-shadow: 0 16px 38px rgba(5, 14, 20, 0.16);
        }

        .profile-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 12px;
        }

        .profile-user {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .avatar-lg {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--green);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 700;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .profile-user h1 {
            margin: 0;
            font-size: 1.25rem;
            line-height: 1.2;
            color: var(--green-dark);
        }

        .role-badge {
            display: inline-block;
            margin-top: 2px;
            padding: 2px 9px;
            border-radius: 50px;
            background: #e8f5e9;
            color: var(--green-dark);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .alert-success {
            padding: 8px 14px;
            border-radius: 8px;
            background: #d4edda;
            color: #155724;
            font-size: 0.84rem;
            font-weight: 500;
        }

        .section-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--green-dark);
            margin: 12px 0 8px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .span-2 { grid-column: span 2; }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 3px;
            color: var(--ink);
        }

        input {
            width: 100%;
            padding: 8px 11px;
            border: 1px solid #cbd6cf;
            border-radius: 7px;
            font-family: inherit;
            font-size: 0.86rem;
        }

        input:disabled {
            background: #f3f6f4;
            color: var(--muted);
            cursor: not-allowed;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .btn-save {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            background: var(--green);
            color: #fff;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-save:hover { background: var(--green-dark); }

        @media (max-width: 768px) {
            body { display: block; padding-top: 80px; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
            .span-2 { grid-column: span 1; }
            .profile-top { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="sky-effects" aria-hidden="true">
        <div class="sky-clouds"></div>
    </div>

    <header class="store-header">
        <div class="header-inner">
            <a class="brand" href="/">
                <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo">
            </a>
            <a class="back-link" href="{{ Auth::user()->rol === 'admin' ? route('administrador.dashboard') : route('tienda') }}">
                ← Volver
            </a>
        </div>
    </header>

    <div class="profile-card">
        <div class="profile-top">
            <div class="profile-user">
                <div class="avatar-lg">{{ substr(Auth::user()->name, 0, 1) }}</div>
                <div>
                    <h1>{{ Auth::user()->name }}</h1>
                    <span class="role-badge">{{ Auth::user()->rol }}</span>
                </div>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
        </div>

        <form action="{{ route('perfil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="section-title" style="margin-top: 0;">Datos de la cuenta</div>
            <div class="form-grid-2">
                <div>
                    <label for="name">Nombre completo</label>
                    <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                </div>
                <div>
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" value="{{ Auth::user()->email }}" disabled>
                </div>
            </div>

            @if(Auth::user()->rol === 'cliente')
                <div class="section-title">Dirección de envío y contacto</div>
                <div class="form-grid-3">
                    <div>
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}">
                    </div>
                    <div class="span-2">
                        <label for="direccion">Calle y número</label>
                        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion ?? '') }}">
                    </div>
                    <div>
                        <label for="colonia">Colonia</label>
                        <input type="text" id="colonia" name="colonia" value="{{ old('colonia', $cliente->colonia ?? '') }}">
                    </div>
                    <div>
                        <label for="ciudad">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" value="{{ old('ciudad', $cliente->ciudad ?? '') }}">
                    </div>
                    <div>
                        <label for="estado">Estado</label>
                        <input type="text" id="estado" name="estado" value="{{ old('estado', $cliente->estado ?? '') }}">
                    </div>
                    <div>
                        <label for="codigo_postal">Código Postal</label>
                        <input type="text" id="codigo_postal" name="codigo_postal" value="{{ old('codigo_postal', $cliente->codigo_postal ?? '') }}">
                    </div>
                    <div class="span-2">
                        <label for="referencias">Referencias de entrega</label>
                        <input type="text" id="referencias" name="referencias" value="{{ old('referencias', $cliente->referencias ?? '') }}">
                    </div>
                </div>
            @endif
<div class="form-footer">
                <button type="submit" class="btn-save">Guardar cambios</button>
            </div>
        </form>
    </div>
</body>
</html>

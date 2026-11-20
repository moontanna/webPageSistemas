<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | SunGo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: #17352b;
            background: linear-gradient(135deg, #102d35 0%, #1d5e49 55%, #68a768 100%);
            font-family: 'Poppins', sans-serif;
        }

        .auth-page {
            display: grid;
            min-height: 100vh;
            place-items: center;
            padding: 28px 16px;
        }

        .auth-card {
            width: min(100%, 460px);
            padding: 38px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 24px 70px rgba(5, 23, 24, 0.28);
        }

        .auth-brand {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .auth-brand img {
            width: 76px;
            height: 76px;
            object-fit: contain;
        }

        .auth-card h1 {
            margin: 0;
            color: #17352b;
            font-size: clamp(1.7rem, 5vw, 2rem);
            font-weight: 700;
            text-align: center;
        }

        .auth-subtitle {
            margin: 8px 0 26px;
            color: #64736d;
            text-align: center;
        }

        .auth-form {
            display: grid;
            gap: 18px;
        }

        .form-field {
            display: grid;
            gap: 7px;
        }

        .form-field label {
            color: #263d34;
            font-size: 0.92rem;
            font-weight: 600;
        }

        .form-field input {
            width: 100%;
            min-height: 48px;
            padding: 10px 13px;
            border: 1px solid #cbd8d1;
            border-radius: 9px;
            background: #fff;
            color: #17352b;
            font: inherit;
        }

        .form-field input:focus {
            border-color: #3e8b57;
            outline: 3px solid rgba(62, 139, 87, 0.16);
        }

        .remember-field {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #53645c;
            font-size: 0.9rem;
        }

        .remember-field input {
            accent-color: #34794a;
        }

        .form-error {
            margin: 0;
            color: #b42318;
            font-size: 0.84rem;
        }

        .auth-button {
            width: 100%;
            min-height: 49px;
            border: 0;
            border-radius: 9px;
            background: #34794a;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .auth-button:hover {
            background: #28643c;
            transform: translateY(-1px);
        }

        .auth-switch {
            margin: 22px 0 10px;
            color: #53645c;
            font-size: 0.92rem;
            text-align: center;
        }

        .auth-switch a,
        .auth-home-link {
            color: #286f41;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-switch a:hover,
        .auth-home-link:hover {
            text-decoration: underline;
        }

        .auth-home-link {
            display: block;
            margin-top: 20px;
            color: #64736d;
            font-size: 0.88rem;
            text-align: center;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 30px 22px;
            }
        }
    </style>
</head>
<body>
    <main class="auth-page">
        <section class="auth-card" aria-label="Acceso a SunGo">
            <a class="auth-brand" href="{{ route('vista_inicio') }}" aria-label="SunGo, inicio">
                <img src="{{ asset('Imagenes/logo-sungo.png') }}" alt="SunGo Energía Solar">
            </a>
            @yield('content')
        </section>
    </main>
</body>
</html>

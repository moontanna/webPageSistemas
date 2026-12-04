<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
<<<<<<< HEAD
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('layouts.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'El correo o la contraseña no son correctos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('vista_inicio'));
    }

    public function showRegistration(): View
    {
        return view('layouts.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Ingresa tu nombre.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('vista_inicio');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
=======
=======
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; // AGREGADO (4a)

class AuthController extends Controller
{
    // Mostrar inicio de sesión del administrador
    public function showAdminLogin()
    {
        return view('auth.login-admin');
    }

    // Validar acceso del administrador
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // AGREGADO (4b): verificar reCAPTCHA v3
        if (!$this->recaptchaValido($request)) {
            return back()->withErrors([
                'email' => 'No pudimos verificar que no eres un robot. Intenta de nuevo.',
            ])->onlyInput('email');
        }

        $credentials['rol'] = 'admin';

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('administrador.dashboard');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas o no eres administrador.',
        ])->onlyInput('email');
    }

    // Mostrar inicio de sesión general
    public function showLogin()
    {
        return view('auth.login');
    }

    // Iniciar sesión de clientes y administradores
    public function login(Request $request)
    {
<<<<<<< HEAD
=======
        
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // AGREGADO (4b): verificar reCAPTCHA v3
        if (!$this->recaptchaValido($request)) {
            return back()->withErrors([
                'email' => 'No pudimos verificar que no eres un robot. Intenta de nuevo.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Si es cliente
            if (Auth::user()->rol === 'cliente') {
                return redirect('/tienda');
            }

            // Si es administrador
            if (Auth::user()->rol === 'admin') {
                return redirect()->route('administrador.dashboard');
            }

            // Si el rol no está autorizado
            Auth::logout();

            return back()->withErrors([
                'email' => 'No tienes permiso para acceder.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos.',
        ])->onlyInput('email');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // AGREGADO (4c): preguntar a Google si el token de reCAPTCHA v3 es válido
    private function recaptchaValido(Request $request): bool
    {
        $token = $request->input('g-recaptcha-response');

        if (!$token) {
            return false;
        }

        try {
            $respuesta = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ])
                ->json();
        } catch (\Exception $e) {
            report($e); // queda registrado en storage/logs/laravel.log
            return false;
        }

        return ($respuesta['success'] ?? false)
            && ($respuesta['action'] ?? '') === 'login'
            && ($respuesta['score'] ?? 0) >= 0.5;
    }
}
<<<<<<< HEAD
>>>>>>> 0ed43dab507ebe108593dbe92742d7d655271fd9
=======
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44

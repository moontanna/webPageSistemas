<?php

namespace App\Http\Controllers;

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

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
}
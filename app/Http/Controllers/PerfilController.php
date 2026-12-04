<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    // Mostrar perfil del administrador
    public function index()
    {
        abort_unless(Auth::user()->rol === 'admin', 403);

        return view('administrador.perfil');
    }

    // Mostrar formulario para editar perfil
    public function editar()
    {
        abort_unless(Auth::user()->rol === 'admin', 403);

        return view('administrador.perfil-editar');
    }

    // Actualizar perfil
    public function actualizar(Request $request)
    {
        abort_unless(Auth::user()->rol === 'admin', 403);

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $usuario = Auth::user();

        $usuario->name = $request->name;

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        return redirect()
            ->route('administrador.perfil')
            ->with('success', 'Tu perfil se actualizó correctamente.');
    }
}


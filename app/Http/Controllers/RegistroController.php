<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistroController extends Controller
{
      // Mostrar formulario de registro
    public function showRegister()
    {
        return view('auth.registro');
    }

    // Registrar nuevo cliente
    public function register(Request $request)
    {
        // Validar información recibida
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',

            'telefono' => 'required|string|max:15',
            'direccion' => 'required|string|max:200',
            'colonia' => 'required|string|max:100',
            'ciudad' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'codigo_postal' => 'required|string|max:10',
            'referencias' => 'nullable|string|max:250',
        ]);

        DB::beginTransaction();

        try {

            // Crear usuario para iniciar sesión
            $idUsuario = DB::table('users')->insertGetId([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => Hash::make($datos['password']),
                'rol' => 'cliente',
                'created_at' => now(),
                'updated_at' => now(),
            ], 'id');

            // Guardar información adicional del cliente
            DB::table('cliente')->insert([
                'id_usuario' => $idUsuario,
                'telefono' => $datos['telefono'],
                'direccion' => $datos['direccion'],
                'colonia' => $datos['colonia'],
                'ciudad' => $datos['ciudad'],
                'estado' => $datos['estado'],
                'codigo_postal' => $datos['codigo_postal'],
                'referencias' => $datos['referencias'] ?? null,
            ]);

            DB::commit();

            return redirect('/login')->with(
                'success',
                'Tu cuenta se creó correctamente. Ahora puedes iniciar sesión.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'No se pudo crear la cuenta: ' . $e->getMessage()
                ]);
        }
    }
}

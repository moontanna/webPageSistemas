<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SeccionController extends Controller
{
   // Consultar secciones
    public function index()
    {
        $secciones = DB::table('secciones')->get();

        return view('administrador.secciones.index', compact('secciones'));
    }

    // Mostrar formulario
    public function create()
    {
        return view('administrador.secciones.create');
    }

    // Guardar sección
    public function store(Request $request)
    {
        $request->validate([
            'nombre_secciones' => 'required|max:150',
        ]);

        DB::table('secciones')->insert([
            'nombre_secciones' => $request->nombre_secciones,
            'status' => 1,
            'fecha_creacion' => now(),
            'usuario_creacion' => auth()->user()->name,
        ]);

        return redirect()
            ->route('administrador.secciones')
            ->with('success', 'Sección registrada correctamente.');
    }   
}

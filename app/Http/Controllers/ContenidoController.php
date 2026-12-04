<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContenidoController extends Controller
{
     // Consultar contenidos
    public function index()
    {
        $contenidos = DB::table('contenido')
            ->join('secciones', 'contenido.id_seccion', '=', 'secciones.id_secciones')
            ->select('contenido.*', 'secciones.nombre_secciones')
            ->get();

        return view('administrador.contenido.index', compact('contenidos'));
    }

    // Mostrar formulario
    public function create()
    {
        $secciones = DB::table('secciones')
            ->where('status', 1)
            ->get();

        return view('administrador.contenido.create', compact('secciones'));
    }

    // Guardar contenido
    public function store(Request $request)
    {
        $request->validate([
            'id_seccion' => 'required|integer|exists:secciones,id_secciones',
            'contenido' => 'required',
        ]);

        DB::table('contenido')->insert([
            'id_seccion' => $request->id_seccion,
            'contenido' => $request->contenido,
            'status' => 1,
            'fecha_creacion' => now(),
            'usuario' => auth()->user()->name,
        ]);

        return redirect()
            ->route('administrador.contenido')
            ->with('success', 'Contenido registrado correctamente.');
    }
}

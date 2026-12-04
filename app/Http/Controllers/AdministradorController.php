<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdministradorController extends Controller
{
    // Consultar productos
    public function index()
    {
        $productos = DB::table('producto')
            ->leftJoin('imagen', 'producto.id_imagen', '=', 'imagen.id_imagen')
            ->select('producto.*', 'imagen.ruta')
            ->get();

        return view('administrador.productos.index', compact('productos'));
    }

    // Mostrar formulario para agregar
    public function create()
    {
        $categorias = DB::table('producto')
            ->select('id_categoria')
            ->distinct()
            ->orderBy('id_categoria')
            ->get();

        return view('administrador.productos.create', compact('categorias'));
    }

    // Guardar producto
    public function store(Request $request)
    {
        $request->validate([
            'id_categoria' => 'required|integer',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'cantidad_disponible' => 'required|integer|min:0',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::beginTransaction();

        try {

            $archivo = $request->file('imagen');

            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();

            $archivo->move(
                public_path('imagenes'),
                $nombreArchivo
            );

            $rutaImagen = 'imagenes/' . $nombreArchivo;

            // Registrar imagen
            $idImagen = DB::table('imagen')->insertGetId([
                'nombre_archivo' => $nombreArchivo,
                'ruta' => $rutaImagen,
            ], 'id_imagen');

            // Registrar producto
            DB::table('producto')->insert([
                'id_categoria' => $request->id_categoria,
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'id_imagen' => $idImagen,
                'precio' => $request->precio,
                'cantidad_disponible' => $request->cantidad_disponible,
                'fecha_registro' => now(),
                'fecha_actualizacion' => now(),
                'usuario' => auth()->user()->name,
            ]);

            DB::commit();

            return redirect()
                ->route('administrador.productos')
                ->with('success', 'Producto agregado correctamente.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'No se pudo guardar el producto: '
                    . $e->getMessage()
                ]);
        }
    }

    // Mostrar formulario para modificar producto
    public function edit($id)
    {
        $producto = DB::table('producto')
            ->leftJoin('imagen', 'producto.id_imagen', '=', 'imagen.id_imagen')
            ->select('producto.*', 'imagen.ruta')
            ->where('producto.id', $id)
            ->first();

        if (!$producto) {
            return redirect()
                ->route('administrador.productos')
                ->with('error', 'Producto no encontrado.');
        }

        $categorias = DB::table('producto')
            ->select('id_categoria')
            ->distinct()
            ->orderBy('id_categoria')
            ->get();

        return view(
            'administrador.productos.edit',
            compact('producto', 'categorias')
        );
    }
        // Actualizar producto
public function update(Request $request, $id)
{
    // Validar datos
    $request->validate([
        'id_categoria' => 'required|integer',
        'nombre' => 'required|string|max:100',
        'descripcion' => 'nullable|string',
        'precio' => 'required|numeric|min:0',
        'cantidad_disponible' => 'required|integer|min:0',
        'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Buscar producto
    $producto = DB::table('producto')
        ->where('id', $id)
        ->first();

    if (!$producto) {
        return redirect()
            ->route('administrador.productos')
            ->with('error', 'Producto no encontrado.');
    }

    DB::beginTransaction();

    try {

        // Datos a actualizar
        $datosProducto = [
            'id_categoria' => $request->id_categoria,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'cantidad_disponible' => $request->cantidad_disponible,
            'fecha_actualizacion' => now(),
            'usuario' => auth()->user()->name,
        ];

        // Comprobar si seleccionó una nueva imagen
        if ($request->hasFile('imagen')) {

            $archivo = $request->file('imagen');

            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();

            // Guardar nueva imagen
            $archivo->move(
                public_path('imagenes'),
                $nombreArchivo
            );

            $rutaImagen = 'imagenes/' . $nombreArchivo;

            if ($producto->id_imagen) {

                // Actualizar imagen existente
                DB::table('imagen')
                    ->where('id_imagen', $producto->id_imagen)
                    ->update([
                        'nombre_archivo' => $nombreArchivo,
                        'ruta' => $rutaImagen,
                    ]);

            } else {

                // Registrar imagen nueva
                $idImagen = DB::table('imagen')->insertGetId([
                    'nombre_archivo' => $nombreArchivo,
                    'ruta' => $rutaImagen,
                ], 'id_imagen');

                $datosProducto['id_imagen'] = $idImagen;
            }
        }

        // Guardar cambios del producto
        DB::table('producto')
            ->where('id', $id)
            ->update($datosProducto);

        DB::commit();

        return redirect()
            ->route('administrador.productos')
            ->with('success', 'Producto actualizado correctamente.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->withErrors([
                'error' => 'No se pudo actualizar el producto: '
                . $e->getMessage()
            ]);
    }
}
    // Eliminar producto
    public function destroy($id)
    {
        $producto = DB::table('producto')
            ->where('id', $id)
            ->first();

        if (!$producto) {
            return redirect()
                ->route('administrador.productos')
                ->with('error', 'Producto no encontrado.');
        }

        $imagen = null;

        DB::beginTransaction();

        try {

            // Eliminar producto
            DB::table('producto')
                ->where('id', $id)
                ->delete();

            // Comprobar si la imagen sigue siendo utilizada
            if ($producto->id_imagen != null) {

                $imagenEnUso = DB::table('producto')
                    ->where('id_imagen', $producto->id_imagen)
                    ->exists();

                // Si ningún otro producto utiliza la imagen
                if (!$imagenEnUso) {

                    $imagen = DB::table('imagen')
                        ->where('id_imagen', $producto->id_imagen)
                        ->first();

                    // Eliminar registro de imagen
                    DB::table('imagen')
                        ->where('id_imagen', $producto->id_imagen)
                        ->delete();
                }
            }

            DB::commit();

            // Eliminar archivo físico de la imagen
            if ($imagen && file_exists(public_path($imagen->ruta))) {
                unlink(public_path($imagen->ruta));
            }

            return redirect()
                ->route('administrador.productos')
                ->with('success', 'Producto eliminado correctamente.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('administrador.productos')
                ->with('error', 'No se pudo eliminar el producto: '
                    . $e->getMessage());
        }
    }
}
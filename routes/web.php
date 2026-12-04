<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\SeccionController;
use App\Http\Controllers\ContenidoController;
use App\Http\Controllers\RegistroController;
<<<<<<< HEAD

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/registro', [AuthController::class, 'showRegistration'])
        ->name('register');
    Route::post('/registro', [AuthController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
=======
use App\Http\Controllers\PerfilController;
<<<<<<< HEAD
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44
=======
use Illuminate\Support\Facades\DB;
>>>>>>> RamaFlor

Route::get('/', function () {

    $contenidos = DB::table('contenido')
        ->join('secciones', 'contenido.id_seccion', '=', 'secciones.id_secciones')
        ->whereIn('secciones.id_secciones', [1, 2, 3, 4, 5])
        ->where('secciones.status', 1)
        ->where('contenido.status', 1)
        ->select(
            'secciones.id_secciones',
            'secciones.nombre_secciones',
            'contenido.id_contenido',
            'contenido.contenido'
        )
        ->orderBy('contenido.id_contenido')
        ->get()
        ->groupBy('id_secciones');
         $productos = DB::table('producto')
        ->leftJoin('imagen', 'producto.id_imagen', '=', 'imagen.id_imagen')
        ->select(
            'producto.id',
            'producto.nombre',
            'imagen.ruta'
        )
        ->get();

    return view('welcome', compact('contenidos', 'productos'));

})->name('vista_inicio');

Route::get('/contact', function () {
    $nombre = 'SunGo';

    return view('contact', ['nombre' => $nombre, 'Especialidad' => 'Paneles Solares']);
})->name('contact');

Route::get('/ventas', [TiendaController::class, 'index'])
    ->name('ventas');

Route::get('/empresa', function () {
    return redirect('/');
})->name('empresa');

Route::get('/tienda', [TiendaController::class, 'index'])
    ->name('tienda');

Route::get('/calculadora', function () {
    return view('calculadora');
})->name('calculadora');

// Inicio de sesión del administrador
Route::get('/administrador/login', [AuthController::class, 'showAdminLogin'])
    ->name('administrador.login');

Route::post('/administrador/login', [AuthController::class, 'loginAdmin'])
    ->name('administrador.login.post');

// Cerrar sesión
Route::post('/administrador/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('administrador.logout');

// Panel del administrador
Route::get('/administrador/dashboard', function () {
    if (!auth()->check() || auth()->user()->rol !== 'admin') {
        abort(403, 'No tienes permiso para acceder.');
    }

    return view('administrador.dashboard');
})->middleware('auth')->name('administrador.dashboard');
// Administración de productos

// Consultar productos
Route::get('/administrador/productos', [AdministradorController::class, 'index'])
    ->middleware('auth')
    ->name('administrador.productos');

// Mostrar formulario para agregar
Route::get('/administrador/productos/crear', [AdministradorController::class, 'create'])
    ->middleware('auth')
    ->name('administrador.productos.create');

// Guardar producto
Route::post('/administrador/productos', [AdministradorController::class, 'store'])
    ->middleware('auth')
    ->name('administrador.productos.store');

// Mostrar formulario para modificar
Route::get('/administrador/productos/{id}/editar', [AdministradorController::class, 'edit'])
    ->middleware('auth')
    ->name('administrador.productos.edit');

// Actualizar producto
Route::put('/administrador/productos/{id}', [AdministradorController::class, 'update'])
    ->middleware('auth')
    ->name('administrador.productos.update');

// Eliminar producto
Route::delete('/administrador/productos/{id}', [AdministradorController::class, 'destroy'])
    ->middleware('auth')
    ->name('administrador.productos.destroy');
    // Administración de secciones
Route::get('/administrador/secciones', [SeccionController::class, 'index'])
    ->middleware('auth')
    ->name('administrador.secciones');

Route::get('/administrador/secciones/crear', [SeccionController::class, 'create'])
    ->middleware('auth')
    ->name('administrador.secciones.create');

Route::post('/administrador/secciones', [SeccionController::class, 'store'])
    ->middleware('auth')
    ->name('administrador.secciones.store');
    // Administración de contenido
Route::get('/administrador/contenido', [ContenidoController::class, 'index'])
    ->middleware('auth')
    ->name('administrador.contenido');

Route::get('/administrador/contenido/crear', [ContenidoController::class, 'create'])
    ->middleware('auth')
    ->name('administrador.contenido.create');

Route::post('/administrador/contenido', [ContenidoController::class, 'store'])
    ->middleware('auth')
    ->name('administrador.contenido.store');
    
// Inicio de sesión general
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

// Registro de clientes
Route::get('/registro', [RegistroController::class, 'showRegister'])
    ->name('registro');

Route::post('/registro', [RegistroController::class, 'register'])
<<<<<<< HEAD
    ->name('registro.post');
=======
    ->name('registro.post');

    // Cerrar sesión general (para que funcione /logout desde cualquier vista)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Ver y actualizar perfil del usuario
Route::middleware('auth')->group(function () {
    Route::get('/perfil', function () {
        $cliente = \Illuminate\Support\Facades\DB::table('cliente')
            ->where('id_usuario', auth()->id())
            ->first();

        return view('perfil', compact('cliente'));
    })->name('perfil');

Route::put('/perfil', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'colonia' => 'nullable|string|max:150',
            'ciudad' => 'nullable|string|max:150',
            'estado' => 'nullable|string|max:150',
            'codigo_postal' => 'nullable|string|max:10',
            'referencias' => 'nullable|string|max:500',
        ]);

        // Actualizar nombre en users
        \Illuminate\Support\Facades\DB::table('users')
            ->where('id', auth()->id())
            ->update([
                'name' => $request->name,
                'updated_at' => now(),
            ]);

        // Si es cliente, actualizar o crear sus datos de envío
        if (auth()->user()->rol === 'cliente') {
            \Illuminate\Support\Facades\DB::table('cliente')->updateOrInsert(
                ['id_usuario' => auth()->id()],
                [
                    'telefono' => $request->telefono,
                    'direccion' => $request->direccion,
                    'colonia' => $request->colonia,
                    'ciudad' => $request->ciudad,
                    'estado' => $request->estado,
                    'codigo_postal' => $request->codigo_postal,
                    'referencias' => $request->referencias,
                ]
            );
        }

        return back()->with('success', 'Tus datos se actualizaron correctamente.');
    })->name('perfil.update');
});

    Route::get('/preguntasfrecuentes', function () {
    return view('pregfrec');
})->name('preguntasfrecuentes');

Route::middleware('auth')->group(function () {

    Route::get('/administrador/perfil', [PerfilController::class, 'index'])
        ->name('administrador.perfil');

    Route::get('/administrador/perfil/editar', [PerfilController::class, 'editar'])
        ->name('administrador.perfil.editar');

    Route::put('/administrador/perfil/actualizar', [PerfilController::class, 'actualizar'])
        ->name('administrador.perfil.actualizar');

});
>>>>>>> 96a93926762ddb96127c6592fec5754849423a44

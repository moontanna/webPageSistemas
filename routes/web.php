<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\SeccionController;
use App\Http\Controllers\ContenidoController;
use App\Http\Controllers\RegistroController;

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

Route::get('/', function () {
    return view('welcome');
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
    ->name('registro.post');
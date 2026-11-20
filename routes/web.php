<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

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

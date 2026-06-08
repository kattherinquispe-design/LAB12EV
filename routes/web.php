<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArtistaController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\CarritoController;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');

Route::middleware('autenticado')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');

    Route::get('artistas', [ArtistaController::class, 'index'])->name('artistas.index');

    Route::middleware('admin')->group(function () {
        Route::get('artistas/create', [ArtistaController::class, 'create'])->name('artistas.create');
        Route::post('artistas', [ArtistaController::class, 'store'])->name('artistas.store');
        Route::get('artistas/{artista}/edit', [ArtistaController::class, 'edit'])->name('artistas.edit');
        Route::put('artistas/{artista}', [ArtistaController::class, 'update'])->name('artistas.update');
        Route::delete('artistas/{artista}', [ArtistaController::class, 'destroy'])->name('artistas.destroy');
    });

    Route::get('artistas/{artista}', [ArtistaController::class, 'show'])->name('artistas.show');

    Route::get('obras', [ObraController::class, 'index'])->name('obras.index');

    Route::middleware('admin')->group(function () {
        Route::get('obras/create', [ObraController::class, 'create'])->name('obras.create');
        Route::post('obras', [ObraController::class, 'store'])->name('obras.store');
        Route::get('obras/{obra}/edit', [ObraController::class, 'edit'])->name('obras.edit');
        Route::put('obras/{obra}', [ObraController::class, 'update'])->name('obras.update');
        Route::delete('obras/{obra}', [ObraController::class, 'destroy'])->name('obras.destroy');
    });

    Route::get('obras/{obra}', [ObraController::class, 'show'])->name('obras.show');

    Route::middleware('usuario')->group(function () {
        Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
        Route::post('/carrito/agregar/{obra}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
        Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
        Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    });
});

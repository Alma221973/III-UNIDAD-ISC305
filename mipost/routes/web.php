<?php

use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\Web\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])
        ->middleware('throttle:6,1,web-login')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/productos/papelera', [ProductoController::class, 'index'])->name('productos.papelera');
    Route::post('/productos/{id}/restaurar', [ProductoController::class, 'restore'])->whereNumber('id')->name('productos.restore');
    Route::resource('productos', ProductoController::class);
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
});

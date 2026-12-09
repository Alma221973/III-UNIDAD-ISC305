<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:6,1,api-login');

Route::middleware(['auth:sanctum', 'throttle:60,1,api-auth'])->group(function (): void {
    Route::name('api.')->group(function (): void {
        Route::get('/productos/papelera', [ProductoController::class, 'index'])->name('productos.papelera');
        Route::post('/productos/{id}/restaurar', [ProductoController::class, 'restore'])->whereNumber('id')->name('productos.restore');
        Route::apiResource('productos', ProductoController::class);
    });
    Route::get('/me', [ApiAuthController::class, 'me']);
    Route::post('/logout', [ApiAuthController::class, 'logout']);
});

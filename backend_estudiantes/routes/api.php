<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;

Route::get('/hola', function () {
    return response()->json([
        'mensaje' => 'Hola mundo desde mi API Laravel',
        'asignatura' => 'ISC-305 Programación Web',
    ]);
});

// Mostrar estudiantes
Route::get('/estudiantes', [EstudianteController::class, 'index']);

// Consultar estudiante por ID
Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])
    ->whereNumber('id');

// Crear estudiante
Route::post('/estudiantes', [EstudianteController::class, 'store']);

// Actualizar estudiante
Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])
    ->whereNumber('id');

// Eliminar estudiante
Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])
    ->whereNumber('id');

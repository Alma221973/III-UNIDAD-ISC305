<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    
    public function index()
    {
        $estudiantes = Estudiante::orderBy('id')->get();

        return response()->json($estudiantes, 200);
    }

    
    public function show(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        return response()->json($estudiante, 200);
    }

    
    public function store(Request $request)
    {
        $datos = $request->validate([
            'numero_cuenta' => [
                'required',
                'string',
                'unique:estudiantes,numero_cuenta'
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => [
                'required',
                'email',
                'unique:estudiantes,correo'
            ],
            'fecha_nacimiento' => [
                'required',
                'date',
                'before_or_equal:today'
            ],
        ]);

        $estudiante = new Estudiante();
        $estudiante->numero_cuenta = $datos['numero_cuenta'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->correo = $datos['correo'];
        $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estudiante->save();

        return response()->json([
            'message' => 'Estudiante creado correctamente.',
            'estudiante' => $estudiante
        ], 201);
    }

    // Actualizar estudiante
    public function update(Request $request, int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $datos = $request->validate([
            'numero_cuenta' => [
                'required',
                'string',
                Rule::unique('estudiantes', 'numero_cuenta')
                    ->ignore($estudiante)
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => [
                'required',
                'email',
                Rule::unique('estudiantes', 'correo')
                    ->ignore($estudiante)
            ],
            'fecha_nacimiento' => [
                'required',
                'date',
                'before_or_equal:today'
            ],
        ]);

        $estudiante->numero_cuenta = $datos['numero_cuenta'];
        $estudiante->nombre = $datos['nombre'];
        $estudiante->correo = $datos['correo'];
        $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estudiante->save();

        return response()->json([
            'message' => 'Estudiante actualizado correctamente.',
            'estudiante' => $estudiante
        ], 200);
    }

    // Eliminar estudiante
    public function destroy(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $estudiante->delete();

        return response()->json([
            'message' => 'Estudiante eliminado correctamente.'
        ], 200);
    }
}

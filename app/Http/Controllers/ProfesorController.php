<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    // GET /api/profesores - Listar todos
    public function index()
    {
        $profesores = Profesor::all();
        return response()->json([
            'success' => true,
            'data' => $profesores
        ], 200);
    }

    // POST /api/profesores - Crear nuevo
    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:100',
            'apellidos'    => 'required|string|max:100',
            'especialidad' => 'required|string|max:150'
        ]);

        $profesor = Profesor::create($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Profesor creado correctamente',
            'data'    => $profesor
        ], 201);
    }

    // GET /api/profesores/{id} - Ver uno
    public function show($id)
    {
        $profesor = Profesor::find($id);

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Profesor no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $profesor
        ], 200);
    }

    // PUT /api/profesores/{id} - Actualizar
    public function update(Request $request, $id)
    {
        $profesor = Profesor::find($id);

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Profesor no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre'       => 'string|max:100',
            'apellidos'    => 'string|max:100',
            'especialidad' => 'string|max:150'
        ]);

        $profesor->update($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Profesor actualizado correctamente',
            'data'    => $profesor
        ], 200);
    }

    // DELETE /api/profesores/{id} - Eliminar
    public function destroy($id)
    {
        $profesor = Profesor::find($id);

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Profesor no encontrado'
            ], 404);
        }

        $profesor->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Profesor eliminado correctamente'
        ], 200);
    }
}
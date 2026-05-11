<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    // GET /api/cursos - Listar todos
    public function index()
    {
        $cursos = Curso::all();
        return response()->json([
            'success' => true,
            'data' => $cursos
        ], 200);
    }

    // POST /api/cursos - Crear nuevo
    public function store(Request $request)
    {
        $request->validate([
            'nombre_curso'  => 'required|string|max:150',
            'codigo_curso'  => 'required|string|max:20|unique:cursos',
            'creditos'      => 'required|integer|min:1',
            'descripcion'   => 'nullable|string'
        ]);

        $curso = Curso::create($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Curso creado correctamente',
            'data'    => $curso
        ], 201);
    }

    // GET /api/cursos/{id} - Ver uno
    public function show($id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Curso no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $curso
        ], 200);
    }

    // PUT /api/cursos/{id} - Actualizar
    public function update(Request $request, $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Curso no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre_curso'  => 'string|max:150',
            'codigo_curso'  => 'string|max:20|unique:cursos,codigo_curso,' . $id . ',id_curso',
            'creditos'      => 'integer|min:1',
            'descripcion'   => 'nullable|string'
        ]);

        $curso->update($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Curso actualizado correctamente',
            'data'    => $curso
        ], 200);
    }

    // DELETE /api/cursos/{id} - Eliminar
    public function destroy($id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Curso no encontrado'
            ], 404);
        }

        $curso->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Curso eliminado correctamente'
        ], 200);
    }
}
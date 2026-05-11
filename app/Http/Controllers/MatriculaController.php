<?php

namespace App\Http\Controllers;

use App\Models\Matricula;
use Illuminate\Http\Request;

class MatriculaController extends Controller
{
    // GET /api/matriculas - Listar todas
    public function index()
    {
        $matriculas = Matricula::with(['alumno', 'curso', 'profesor', 'horario'])->get();
        return response()->json([
            'success' => true,
            'data' => $matriculas
        ], 200);
    }

    // POST /api/matriculas - Crear nueva
    public function store(Request $request)
    {
        $request->validate([
            'id_alumno'      => 'required|exists:alumnos,id_alumno',
            'id_curso'       => 'required|exists:cursos,id_curso',
            'id_profesor'    => 'nullable|exists:profesores,id_profesor',
            'id_horario'     => 'nullable|exists:horarios,id_horario',
            'semestre'       => 'required|string|max:20',
            'fecha_matricula'=> 'required|date',
            'nota_final'     => 'nullable|numeric|min:0|max:20',
            'estado'         => 'in:aprobado,reprobado,cursando'
        ]);

        $matricula = Matricula::create($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Matrícula creada correctamente',
            'data'    => $matricula
        ], 201);
    }

    // GET /api/matriculas/{id} - Ver una
    public function show($id)
    {
        $matricula = Matricula::with(['alumno', 'curso', 'profesor', 'horario'])->find($id);

        if (!$matricula) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Matrícula no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $matricula
        ], 200);
    }

    // PUT /api/matriculas/{id} - Actualizar
    public function update(Request $request, $id)
    {
        $matricula = Matricula::find($id);

        if (!$matricula) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Matrícula no encontrada'
            ], 404);
        }

        $request->validate([
            'id_alumno'      => 'exists:alumnos,id_alumno',
            'id_curso'       => 'exists:cursos,id_curso',
            'id_profesor'    => 'nullable|exists:profesores,id_profesor',
            'id_horario'     => 'nullable|exists:horarios,id_horario',
            'semestre'       => 'string|max:20',
            'fecha_matricula'=> 'date',
            'nota_final'     => 'nullable|numeric|min:0|max:20',
            'estado'         => 'in:aprobado,reprobado,cursando'
        ]);

        $matricula->update($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Matrícula actualizada correctamente',
            'data'    => $matricula
        ], 200);
    }

    // DELETE /api/matriculas/{id} - Eliminar
    public function destroy($id)
    {
        $matricula = Matricula::find($id);

        if (!$matricula) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Matrícula no encontrada'
            ], 404);
        }

        $matricula->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Matrícula eliminada correctamente'
        ], 200);
    }
}

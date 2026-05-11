<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    // GET /api/horarios - Listar todos
    public function index()
    {
        $horarios = Horario::with('curso')->get();
        return response()->json([
            'success' => true,
            'data' => $horarios
        ], 200);
    }

    // POST /api/horarios - Crear nuevo
    public function store(Request $request)
    {
        $request->validate([
            'id_curso'    => 'required|exists:cursos,id_curso',
            'dia_semana'  => 'required|string|max:20',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin'    => 'required|date_format:H:i|after:hora_inicio',
            'id_aula'     => 'required|string|max:20'
        ]);

        $horario = Horario::create($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Horario creado correctamente',
            'data'    => $horario
        ], 201);
    }

    // GET /api/horarios/{id} - Ver uno
    public function show($id)
    {
        $horario = Horario::with('curso')->find($id);

        if (!$horario) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Horario no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $horario
        ], 200);
    }

    // PUT /api/horarios/{id} - Actualizar
    public function update(Request $request, $id)
    {
        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Horario no encontrado'
            ], 404);
        }

        $request->validate([
            'id_curso'    => 'exists:cursos,id_curso',
            'dia_semana'  => 'string|max:20',
            'hora_inicio' => 'date_format:H:i',
            'hora_fin'    => 'date_format:H:i',
            'id_aula'     => 'string|max:20'
        ]);

        $horario->update($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Horario actualizado correctamente',
            'data'    => $horario
        ], 200);
    }

    // DELETE /api/horarios/{id} - Eliminar
    public function destroy($id)
    {
        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Horario no encontrado'
            ], 404);
        }

        $horario->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Horario eliminado correctamente'
        ], 200);
    }
}
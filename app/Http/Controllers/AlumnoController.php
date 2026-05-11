<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    // GET /api/alumnos - Listar todos
    public function index()
    {
        $alumnos = Alumno::all();
        return response()->json([
            'success' => true,
            'data' => $alumnos
        ], 200);
    }

    // POST /api/alumnos - Crear nuevo
    public function store(Request $request)
    {
        $request->validate([
            'nombre'            => 'required|string|max:100',
            'apellidos'         => 'required|string|max:100',
            'fecha_nacimiento'  => 'required|date',
            'dni'               => 'required|string|max:8|unique:alumnos',
            'direccion'         => 'required|string|max:200',
            'telefono'          => 'required|string|max:15',
            'email'             => 'required|email|unique:alumnos',
            'estado_matricula'  => 'in:matriculado,inactivo'
        ]);

        $alumno = Alumno::create($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Alumno creado correctamente',
            'data'    => $alumno
        ], 201);
    }

    // GET /api/alumnos/{id} - Ver uno
    public function show($id)
    {
        $alumno = Alumno::find($id);

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Alumno no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $alumno
        ], 200);
    }

    // PUT /api/alumnos/{id} - Actualizar
    public function update(Request $request, $id)
    {
        $alumno = Alumno::find($id);

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Alumno no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre'            => 'string|max:100',
            'apellidos'         => 'string|max:100',
            'fecha_nacimiento'  => 'date',
            'dni'               => 'string|max:8|unique:alumnos,dni,' . $id . ',id_alumno',
            'direccion'         => 'string|max:200',
            'telefono'          => 'string|max:15',
            'email'             => 'email|unique:alumnos,email,' . $id . ',id_alumno',
            'estado_matricula'  => 'in:matriculado,inactivo'
        ]);

        $alumno->update($request->all());

        return response()->json([
            'success' => true,
            'mensaje' => 'Alumno actualizado correctamente',
            'data'    => $alumno
        ], 200);
    }

    // DELETE /api/alumnos/{id} - Eliminar
    public function destroy($id)
    {
        $alumno = Alumno::find($id);

        if (!$alumno) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Alumno no encontrado'
            ], 404);
        }

        $alumno->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Alumno eliminado correctamente'
        ], 200);
    }
}
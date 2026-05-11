<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorWebController extends Controller
{
    public function index()
    {
        $profesores = Profesor::all();
        return view('profesores.index', compact('profesores'));
    }

    public function create()
    {
        return view('profesores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'apellido'    => 'required|string|max:255',
            'email'       => 'required|email|unique:profesores',
            'telefono'    => 'nullable|string|max:20',
            'especialidad'=> 'nullable|string|max:255',
            'dni'         => 'required|string|unique:profesores|max:20',
        ]);

        Profesor::create($request->all());
        return redirect()->route('profesores.index')->with('success', 'Profesor creado correctamente.');
    }

    public function show(string $id)
    {
        $profesor = Profesor::findOrFail($id);
        return view('profesores.show', compact('profesor'));
    }

    public function edit(string $id)
    {
        $profesor = Profesor::findOrFail($id);
        return view('profesores.edit', compact('profesor'));
    }

    public function update(Request $request, string $id)
    {
        $profesor = Profesor::findOrFail($id);

        $request->validate([
            'nombre'      => 'required|string|max:255',
            'apellido'    => 'required|string|max:255',
            'email'       => 'required|email|unique:profesores,email,' . $id,
            'telefono'    => 'nullable|string|max:20',
            'especialidad'=> 'nullable|string|max:255',
            'dni'         => 'required|string|max:20|unique:profesores,dni,' . $id,
        ]);

        $profesor->update($request->all());
        return redirect()->route('profesores.index')->with('success', 'Profesor actualizado.');
    }

    public function destroy(string $id)
    {
        $profesor = Profesor::findOrFail($id);
        $profesor->delete();
        return redirect()->route('profesores.index')->with('success', 'Profesor eliminado.');
    }
}
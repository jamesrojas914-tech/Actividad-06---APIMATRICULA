<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AlumnoWebController;
use App\Http\Controllers\Web\CursoWebController;
use App\Http\Controllers\Web\ProfesorWebController;
use App\Models\Alumno;
use App\Models\Curso;
use App\Models\Profesor;

// Página principal redirige al dashboard
Route::get('/', function () {
    return redirect('/dashboard');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalAlumnos'   => Alumno::count(),
        'totalCursos'    => Curso::count(),
        'totalProfesores'=> Profesor::count(),
    ]);
});

Route::resource('alumnos', AlumnoWebController::class);
Route::resource('cursos', CursoWebController::class);
Route::resource('profesores', ProfesorWebController::class);
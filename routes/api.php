<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\MatriculaController;

/*
|--------------------------------------------------------------------------
| API Routes - Sistema de Matrícula
|--------------------------------------------------------------------------
*/

// ── ALUMNOS ──────────────────────────────────────────────
// GET    /api/alumnos         → index   (listar todos)
// POST   /api/alumnos         → store   (crear nuevo)
// GET    /api/alumnos/{id}    → show    (ver uno)
// PUT    /api/alumnos/{id}    → update  (actualizar)
// DELETE /api/alumnos/{id}    → destroy (eliminar)
Route::apiResource('alumnos', AlumnoController::class);

// ── PROFESORES ───────────────────────────────────────────
// GET    /api/profesores         → index
// POST   /api/profesores         → store
// GET    /api/profesores/{id}    → show
// PUT    /api/profesores/{id}    → update
// DELETE /api/profesores/{id}    → destroy
Route::apiResource('profesores', ProfesorController::class);

// ── CURSOS ───────────────────────────────────────────────
// GET    /api/cursos         → index
// POST   /api/cursos         → store
// GET    /api/cursos/{id}    → show
// PUT    /api/cursos/{id}    → update
// DELETE /api/cursos/{id}    → destroy
Route::apiResource('cursos', CursoController::class);

// ── HORARIOS ─────────────────────────────────────────────
// GET    /api/horarios         → index
// POST   /api/horarios         → store
// GET    /api/horarios/{id}    → show
// PUT    /api/horarios/{id}    → update
// DELETE /api/horarios/{id}    → destroy
Route::apiResource('horarios', HorarioController::class);

// ── MATRÍCULAS ───────────────────────────────────────────
// GET    /api/matriculas         → index
// POST   /api/matriculas         → store
// GET    /api/matriculas/{id}    → show
// PUT    /api/matriculas/{id}    → update
// DELETE /api/matriculas/{id}    → destroy
Route::apiResource('matriculas', MatriculaController::class);
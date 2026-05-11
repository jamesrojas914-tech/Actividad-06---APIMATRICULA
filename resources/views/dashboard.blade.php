@extends('layouts.app')
@section('content')

<div class="mb-4">
    <h2 class="fw-bold" style="color: #1e2a3a;">
        <i class="bi bi-speedometer2 text-primary"></i> Dashboard
    </h2>
    <p class="text-muted">Bienvenido al Sistema de Matrícula - SENATI</p>
</div>

<!-- TARJETAS ESTADÍSTICAS -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="number">{{ $totalAlumnos }}</div>
                    <div class="label">Total Alumnos</div>
                </div>
                <div class="icon"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="mt-3">
                <a href="/alumnos" class="btn btn-sm btn-light fw-bold">
                    <i class="bi bi-arrow-right"></i> Ver Alumnos
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="number">{{ $totalCursos }}</div>
                    <div class="label">Total Cursos</div>
                </div>
                <div class="icon"><i class="bi bi-book-fill"></i></div>
            </div>
            <div class="mt-3">
                <a href="/cursos" class="btn btn-sm btn-light fw-bold">
                    <i class="bi bi-arrow-right"></i> Ver Cursos
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card orange">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="number">{{ $totalProfesores }}</div>
                    <div class="label">Total Profesores</div>
                </div>
                <div class="icon"><i class="bi bi-person-badge-fill"></i></div>
            </div>
            <div class="mt-3">
                <a href="/profesores" class="btn btn-sm btn-light fw-bold">
                    <i class="bi bi-arrow-right"></i> Ver Profesores
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ACCESOS RÁPIDOS -->
<div class="row g-4">
    <div class="col-md-4">
        <div class="table-container text-center">
            <i class="bi bi-people-fill text-primary" style="font-size:3rem"></i>
            <h5 class="fw-bold mt-3">Gestión de Alumnos</h5>
            <p class="text-muted">Agrega, edita y elimina alumnos del sistema</p>
            <a href="/alumnos" class="btn btn-primary w-100">
                <i class="bi bi-arrow-right-circle"></i> Ir a Alumnos
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="table-container text-center">
            <i class="bi bi-book-fill text-success" style="font-size:3rem"></i>
            <h5 class="fw-bold mt-3">Gestión de Cursos</h5>
            <p class="text-muted">Administra los cursos disponibles en el sistema</p>
            <a href="/cursos" class="btn btn-success w-100">
                <i class="bi bi-arrow-right-circle"></i> Ir a Cursos
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="table-container text-center">
            <i class="bi bi-person-badge-fill text-warning" style="font-size:3rem"></i>
            <h5 class="fw-bold mt-3">Gestión de Profesores</h5>
            <p class="text-muted">Administra los profesores registrados en el sistema</p>
            <a href="/profesores" class="btn btn-warning w-100 text-white">
                <i class="bi bi-arrow-right-circle"></i> Ir a Profesores
            </a>
        </div>
    </div>
</div>

@endsection
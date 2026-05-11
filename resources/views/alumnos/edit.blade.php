@extends('layouts.app')
@section('content')
<div class="table-container">
    <h2 class="mb-4"><i class="bi bi-pencil-square text-warning"></i> Editar Alumno</h2>
    <form action="/alumnos/{{ $alumno->id_alumno }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" value="{{ $alumno->nombre }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Apellidos</label>
                <input type="text" name="apellidos" class="form-control" value="{{ $alumno->apellidos }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control" value="{{ $alumno->fecha_nacimiento }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">DNI</label>
                <input type="text" name="dni" class="form-control" value="{{ $alumno->dni }}" maxlength="8" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $alumno->email }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="{{ $alumno->telefono }}" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="{{ $alumno->direccion }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Estado Matrícula</label>
                <select name="estado_matricula" class="form-select">
                    <option value="matriculado" {{ $alumno->estado_matricula == 'matriculado' ? 'selected' : '' }}>Matriculado</option>
                    <option value="inactivo" {{ $alumno->estado_matricula == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
        </div>
        <a href="/alumnos" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancelar</a>
        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Actualizar</button>
    </form>
</div>
@endsection
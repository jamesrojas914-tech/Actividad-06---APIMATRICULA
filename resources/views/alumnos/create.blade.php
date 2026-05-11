@extends('layouts.app')
@section('content')
<div class="table-container">
    <h2 class="mb-4"><i class="bi bi-person-plus-fill text-primary"></i> Agregar Alumno</h2>
    <form action="/alumnos" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Apellidos</label>
                <input type="text" name="apellidos" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">DNI</label>
                <input type="text" name="dni" class="form-control" maxlength="8" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Teléfono</label>
                <input type="text" name="telefono" class="form-control" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Dirección</label>
                <input type="text" name="direccion" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Estado Matrícula</label>
                <select name="estado_matricula" class="form-select">
                    <option value="matriculado">Matriculado</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
        </div>
        <a href="/alumnos" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
    </form>
</div>
@endsection
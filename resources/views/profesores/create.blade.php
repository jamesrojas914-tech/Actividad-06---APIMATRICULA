@extends('layouts.app')
@section('content')
<div class="table-container">
    <h2 class="mb-4"><i class="bi bi-person-plus-fill text-primary"></i> Agregar Profesor</h2>
    <form action="/profesores" method="POST">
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
                <label class="form-label fw-bold">Especialidad</label>
                <input type="text" name="especialidad" class="form-control" required>
            </div>
        </div>
        <a href="/profesores" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
    </form>
</div>
@endsection
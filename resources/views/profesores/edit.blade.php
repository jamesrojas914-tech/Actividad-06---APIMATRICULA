@extends('layouts.app')
@section('content')
<div class="table-container">
    <h2 class="mb-4"><i class="bi bi-pencil-square text-warning"></i> Editar Profesor</h2>
    <form action="/profesores/{{ $profesor->id_profesor }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nombre</label>
                <input type="text" name="nombre" class="form-control" value="{{ $profesor->nombre }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Apellidos</label>
                <input type="text" name="apellidos" class="form-control" value="{{ $profesor->apellidos }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Especialidad</label>
                <input type="text" name="especialidad" class="form-control" value="{{ $profesor->especialidad }}" required>
            </div>
        </div>
        <a href="/profesores" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancelar</a>
        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Actualizar</button>
    </form>
</div>
@endsection
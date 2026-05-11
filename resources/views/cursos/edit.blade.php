@extends('layouts.app')
@section('content')
<div class="table-container">
    <h2 class="mb-4"><i class="bi bi-pencil-square text-warning"></i> Editar Curso</h2>
    <form action="/cursos/{{ $curso->id_curso }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nombre del Curso</label>
                <input type="text" name="nombre_curso" class="form-control" value="{{ $curso->nombre_curso }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Código del Curso</label>
                <input type="text" name="codigo_curso" class="form-control" value="{{ $curso->codigo_curso }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Créditos</label>
                <input type="number" name="creditos" class="form-control" value="{{ $curso->creditos }}" min="1" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3">{{ $curso->descripcion }}</textarea>
            </div>
        </div>
        <a href="/cursos" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancelar</a>
        <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Actualizar</button>
    </form>
</div>
@endsection
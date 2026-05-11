@extends('layouts.app')
@section('content')
<div class="table-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book-fill text-primary"></i> Tabla de Cursos</h2>
        <a href="/cursos/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Agregar Curso
        </a>
    </div>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre Curso</th>
                <th>Código</th>
                <th>Créditos</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cursos as $curso)
            <tr>
                <td>{{ $curso->id_curso }}</td>
                <td>{{ $curso->nombre_curso }}</td>
                <td>{{ $curso->codigo_curso }}</td>
                <td>{{ $curso->creditos }}</td>
                <td>{{ $curso->descripcion }}</td>
                <td>
                    <a href="/cursos/{{ $curso->id_curso }}/edit" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <form action="/cursos/{{ $curso->id_curso }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar curso?')">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
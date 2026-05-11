@extends('layouts.app')
@section('content')
<div class="table-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-badge-fill text-primary"></i> Tabla de Profesores</h2>
        <a href="/profesores/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Agregar Profesor
        </a>
    </div>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Especialidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($profesores as $profesor)
            <tr>
                <td>{{ $profesor->id_profesor }}</td>
                <td>{{ $profesor->nombre }}</td>
                <td>{{ $profesor->apellidos }}</td>
                <td>{{ $profesor->especialidad }}</td>
                <td>
                    <a href="/profesores/{{ $profesor->id_profesor }}/edit" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <form action="/profesores/{{ $profesor->id_profesor }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar profesor?')">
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
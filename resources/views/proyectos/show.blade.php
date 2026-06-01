@extends('layouts.app')

@section('content')

<a href="/proyectos" class="btn btn-outline-secondary btn-sm mb-3">
    &larr; Volver a proyectos
</a>

<div class="hero">
    <h1>{{ $proyecto->nombre }}</h1>
    <p class="lead mb-1">{{ $proyecto->descripcion }}</p>
    <p class="mb-0">
        Responsable: <strong>{{ $proyecto->usuario->nombre }}</strong>
    </p>
</div>

<h3 class="section-title mb-3">Tareas del proyecto</h3>

@if($proyecto->tareas->isEmpty())
    <div class="alert alert-info">Este proyecto no tiene tareas aún.</div>
@else
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Tarea</th>
                        <th>Estado</th>
                        <th>Responsable</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($proyecto->tareas as $tarea)
                        <tr>
                            <td>{{ $tarea->titulo }}</td>

                            <td>
                                @if($tarea->estado == 'completada')
                                    <span class="badge bg-success">Completada</span>
                                @elseif($tarea->estado == 'en_progreso')
                                    <span class="badge bg-warning text-dark">En progreso</span>
                                @else
                                    <span class="badge bg-secondary">Pendiente</span>
                                @endif
                            </td>

                            <td>{{ $tarea->usuario->nombre }}</td>

                            <td>
                                <a href="/tareas/{{ $tarea->id }}" class="btn btn-sm btn-outline-primary">
                                    Ver comentarios
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
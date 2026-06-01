@extends('layouts.app')

@section('content')

<div class="hero">
    <h1>Todas las Tareas</h1>
    <p class="mb-0">Listado general de tareas, proyectos y responsables.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tarea</th>
                    <th>Proyecto</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Detalle</th>
                </tr>
            </thead>

            <tbody>
                @foreach($tareas as $tarea)
                    <tr>
                        <td>{{ $tarea->titulo }}</td>

                        <td>
                            <a href="/proyectos/{{ $tarea->proyecto_id }}">
                                {{ $tarea->proyecto->nombre }}
                            </a>
                        </td>

                        <td>{{ $tarea->usuario->nombre }}</td>

                        <td>
                            @php
                                $colores = [
                                    'completada' => 'success',
                                    'en_progreso' => 'warning',
                                    'pendiente' => 'secondary',
                                ];
                            @endphp

                            <span class="badge bg-{{ $colores[$tarea->estado] ?? 'secondary' }}">
                                {{ $tarea->estado }}
                            </span>
                        </td>

                        <td>
                            <a href="/tareas/{{ $tarea->id }}" class="btn btn-sm btn-outline-info">
                                Ver
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
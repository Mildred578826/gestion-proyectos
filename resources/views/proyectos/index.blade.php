@extends('layouts.app')

@section('content')

<div class="hero">
    <h1 class="mb-2">Gestión de Proyectos</h1>
    <p class="mb-0">Consulta los proyectos registrados y sus responsables.</p>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title">Proyectos</h2>
    <span class="badge bg-dark fs-6">{{ $proyectos->count() }} proyectos</span>
</div>

<div class="row g-4">
    @foreach($proyectos as $proyecto)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $proyecto->nombre }}</h5>
                    <p class="card-text text-muted">{{ $proyecto->descripcion }}</p>

                    <small class="text-secondary">
                        Creado por: <strong>{{ $proyecto->usuario->nombre }}</strong>
                    </small>
                </div>

                <div class="card-footer bg-white">
                    <a href="/proyectos/{{ $proyecto->id }}" class="btn btn-primary btn-sm">
                        Ver tareas
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection
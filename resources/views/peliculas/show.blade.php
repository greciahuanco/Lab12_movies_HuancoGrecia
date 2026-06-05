@extends('layouts.app')

@section('content')

<h1 class="mb-4">Detalle de la Película</h1>

<div class="card">
    <div class="row g-0">
        <div class="col-md-3">
            @if($pelicula->poster)
                <img src="{{ asset('storage/' . $pelicula->poster) }}" class="img-fluid rounded-start" alt="Poster">
            @else
                <div class="bg-secondary text-white text-center p-5">Sin imagen</div>
            @endif
        </div>
        <div class="col-md-9">
            <div class="card-body">
                <h5 class="card-title">{{ $pelicula->titulo }}</h5>
                <p class="card-text"><strong>Duración:</strong> {{ $pelicula->duracion }} minutos</p>
                <p class="card-text"><strong>Género:</strong> {{ $pelicula->genero->nombre }}</p>
                <p class="card-text"><strong>Descripción del género:</strong> {{ $pelicula->genero->descripcion ?? 'No disponible' }}</p>
                <a href="{{ route('peliculas.edit', $pelicula->pelicula_id) }}" class="btn btn-warning">Editar</a>
                <a href="{{ route('peliculas.index') }}" class="btn btn-secondary">Regresar</a>
            </div>
        </div>
    </div>
</div>

@endsection
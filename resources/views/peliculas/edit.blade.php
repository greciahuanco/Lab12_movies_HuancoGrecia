@extends('layouts.app')

@section('content')

<h1 class="mb-4">Editar Película</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Se encontraron los siguientes errores:</strong>
        <ul>
            @foreach ($errors->all() as $errorMessage)
                <li>{{ $errorMessage }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('peliculas.update', $pelicula->pelicula_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="movieTitle" class="form-label">Título:</label>
        <input type="text" name="titulo" id="movieTitle" class="form-control" value="{{ $pelicula->titulo }}" required>
    </div>

    <div class="mb-3">
        <label for="movieDuration" class="form-label">Duración (minutos):</label>
        <input type="number" name="duracion" id="movieDuration" class="form-control" value="{{ $pelicula->duracion }}" required>
    </div>

    <div class="mb-3">
        <label for="moviePoster" class="form-label">Poster (imagen):</label>
        @if($pelicula->poster)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $pelicula->poster) }}" width="80" height="100" style="object-fit: cover;">
            </div>
        @endif
        <input type="file" name="poster" id="moviePoster" class="form-control" accept="image/*">
        <small class="text-muted">Dejar vacío para mantener la imagen actual.</small>
    </div>

    <div class="mb-3">
        <label for="movieGenre" class="form-label">Género:</label>
        <select name="genero_id" id="movieGenre" class="form-control" required>
            <option value="">[ SELECCIONE ]</option>
            @foreach ($generos as $generoItem)
                <option value="{{ $generoItem->genero_id }}" {{ $generoItem->genero_id == $pelicula->genero_id ? 'selected' : '' }}>
                    {{ $generoItem->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('peliculas.index') }}" class="btn btn-secondary">Regresar</a>
</form>

@endsection
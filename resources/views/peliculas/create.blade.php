@extends('layouts.app')

@section('content')

<h1 class="mb-4">Agregar Película</h1>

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

<form action="{{ route('peliculas.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="movieTitle" class="form-label">Título:</label>
        <input type="text" name="titulo" id="movieTitle" class="form-control" value="{{ old('titulo') }}" required>
    </div>

    <div class="mb-3">
        <label for="movieDuration" class="form-label">Duración (minutos):</label>
        <input type="number" name="duracion" id="movieDuration" class="form-control" value="{{ old('duracion') }}" required>
    </div>

    <div class="mb-3">
        <label for="moviePoster" class="form-label">Poster (imagen):</label>
        <input type="file" name="poster" id="moviePoster" class="form-control" accept="image/*">
        <small class="text-muted">Formatos permitidos: jpeg, png, jpg. Máximo 2MB.</small>
    </div>

    <div class="mb-3">
        <label for="movieGenre" class="form-label">Género:</label>
        <select name="genero_id" id="movieGenre" class="form-control" required>
            <option value="">[ SELECCIONE ]</option>
            @foreach ($generos as $generoItem)
                <option value="{{ $generoItem->genero_id }}" {{ old('genero_id') == $generoItem->genero_id ? 'selected' : '' }}>
                    {{ $generoItem->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('peliculas.index') }}" class="btn btn-secondary">Regresar</a>
</form>

@endsection
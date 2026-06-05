@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Lista de Películas</h1>
    <a href="{{ route('peliculas.create') }}" class="btn btn-primary">Agregar Película</a>
</div>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Poster</th>
                <th>Título</th>
                <th>Duración (min)</th>
                <th>Género</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peliculas as $peliculaItem)
            <tr>
                <td>{{ $peliculaItem->pelicula_id }}</td>
                <td>
                    @if($peliculaItem->poster)
                        <img src="{{ asset('storage/' . $peliculaItem->poster) }}" width="50" height="70" style="object-fit: cover;">
                    @else
                        <span class="text-muted">Sin imagen</span>
                    @endif
                </td>
                <td>{{ $peliculaItem->titulo }}</td>
                <td>{{ $peliculaItem->duracion }} min</td>
                <td>{{ $peliculaItem->genero->nombre }}</td>
                <td>
                    <a href="{{ route('peliculas.show', $peliculaItem->pelicula_id) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('peliculas.edit', $peliculaItem->pelicula_id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('peliculas.destroy', $peliculaItem->pelicula_id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta película?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $peliculas->links() }}
@endsection
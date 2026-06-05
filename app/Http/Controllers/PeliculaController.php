<?php

namespace App\Http\Controllers;

use App\Models\Genero;
use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index()
    {
        $peliculas = Pelicula::with('genero')->orderBy('titulo')->paginate(10);
        return view('peliculas.index', compact('peliculas'));
    }

    public function create()
    {
        $generos = Genero::all();
        return view('peliculas.create', compact('generos'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'duracion' => ['required', 'integer', 'min:1'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'genero_id' => ['required', 'exists:generos,genero_id']
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        Pelicula::create([
            'titulo' => $request->titulo,
            'duracion' => $request->duracion,
            'poster' => $posterPath,
            'genero_id' => $request->genero_id
        ]);

        return redirect()->route('peliculas.index');
    }

    public function show(string $peliculaId)
    {
        $pelicula = Pelicula::with('genero')->findOrFail($peliculaId);
        return view('peliculas.show', compact('pelicula'));
    }

    public function edit(string $peliculaId)
    {
        $pelicula = Pelicula::findOrFail($peliculaId);
        $generos = Genero::all();
        return view('peliculas.edit', compact('pelicula', 'generos'));
    }

    public function update(Request $request, string $peliculaId)
    {
        $validatedData = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'duracion' => ['required', 'integer', 'min:1'],
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'genero_id' => ['required', 'exists:generos,genero_id']
        ]);

        $pelicula = Pelicula::findOrFail($peliculaId);

        $posterPath = $pelicula->poster;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $pelicula->update([
            'titulo' => $request->titulo,
            'duracion' => $request->duracion,
            'poster' => $posterPath,
            'genero_id' => $request->genero_id
        ]);

        return redirect()->route('peliculas.index');
    }

    public function destroy(string $peliculaId)
    {
        $pelicula = Pelicula::findOrFail($peliculaId);
        $pelicula->delete();

        return redirect()->route('peliculas.index');
    }
}
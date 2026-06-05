<?php

use App\Http\Controllers\PeliculaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('peliculas.index');
});

Route::resource('peliculas', PeliculaController::class);
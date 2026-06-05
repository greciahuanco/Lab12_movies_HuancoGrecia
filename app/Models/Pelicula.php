<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelicula extends Model
{
    protected $table = 'peliculas';
    protected $primaryKey = 'pelicula_id';
    protected $fillable = ['titulo', 'duracion', 'poster', 'genero_id'];

    public function genero(): BelongsTo
    {
        return $this->belongsTo(Genero::class, 'genero_id', 'genero_id');
    }
}
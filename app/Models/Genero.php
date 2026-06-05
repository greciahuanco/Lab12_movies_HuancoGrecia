<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genero extends Model
{
    protected $table = 'generos';
    protected $primaryKey = 'genero_id';
    protected $fillable = ['nombre', 'descripcion'];

    public function peliculas(): HasMany
    {
        return $this->hasMany(Pelicula::class, 'genero_id', 'genero_id');
    }
}
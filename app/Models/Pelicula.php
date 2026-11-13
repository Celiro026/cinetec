<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelicula extends Model
{
    // Campos que se pueden registrar.
    protected $fillable = [
        'titulo',
        'sinopsis',
        'genero',
        'duracion',
        'director',
        'clasificacion',
        'idioma',
        'modalidad',
        'fecha_estreno',
        'imagen_poster',
        'estado',
    ];

    // Una película tiene muchas funciones.
    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }
}

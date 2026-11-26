<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

// Modelo de películas utilizado por CineTec.
#[Fillable([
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
    'estado'
])]
class Pelicula extends Model
{
    // LABORATORIO 12: Relación entre película y funciones.
    // Una película puede tener muchas funciones.
    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }

    // Convierte los campos a sus tipos correspondientes.
    protected function casts(): array
    {
        return [
            'duracion' => 'integer',
            'fecha_estreno' => 'date',
        ];
    }


    // Permite consultar solamente las películas activas.
    #[Scope]
    protected function activas(Builder $consulta): Builder
    {
        return $consulta->where('estado', 'activa');
    }

}

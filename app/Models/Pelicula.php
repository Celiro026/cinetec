<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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
    // Convertir los campos a sus tipos correspondientes
    protected function casts(): array
    {
        return [
            'duracion'      => 'integer',
            'fecha_estreno' => 'date',  
        ];
    }

    // Consultar solamente las películas activas
    #[Scope]
    protected function activas(Builder $consulta): void
    {
        $consulta->where('estado', 'activa');
    }
}

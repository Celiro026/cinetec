<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;//relacion de uno a muchos
use Illuminate\Database\Eloquent\Attributes\Fillable;//indica que campos se pueden llenar de la tabla
use Illuminate\Database\Eloquent\Attributes\Scope;//define un scope para filtrar resultados de la tabla
use Illuminate\Database\Eloquent\Builder;//permite construir consultas a la base de datos

// Indica que campos pueden recibir datos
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

    // Permite consultar reutilizables
    #[Scope]
    protected function activas(Builder $consulta): Builder
    {
        return $consulta->where('estado', 'activa');//filtra
    }

}

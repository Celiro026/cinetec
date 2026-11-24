<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sala extends Model
{
    // Campos que se pueden registrar.
    protected $fillable = [
        'nombre_sala',
        'tipo_sala',
        'filas',
        'columnas',
        'capacidad',
        'asientos_bloqueados',
        'estado',
    ];

    protected $casts = [
        'asientos_bloqueados' => 'array',
    ];

    // Una sala tiene muchas funciones.
    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }
}


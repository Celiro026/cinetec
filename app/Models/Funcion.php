<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Funcion extends Model
{
    // Nombre de la tabla en la base de datos MySQL.
    protected $table = 'funciones';

    // Campos que se pueden registrar.
    protected $fillable = [
        'pelicula_id',
        'sala_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'precio_entrada',
        'estado',
    ];

    // Cada función pertenece a una película.
    public function pelicula(): BelongsTo
    {
        return $this->belongsTo(Pelicula::class);
    }

    // Cada función pertenece a una sala.
    public function sala(): BelongsTo
    {
        return $this->belongsTo(Sala::class);
    }
}

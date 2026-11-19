<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoConfiteria extends Model
{
    // Nombre de la tabla.
    protected $table = 'productos_confiteria';

    // Categorías permitidas en CineTec.
    public const CATEGORIAS = [
        'Bebidas',
        'Canchita',
        'Golosinas',
        'Snacks',
        'Otros',
    ];

    // Campos que se pueden registrar o actualizar.
    protected $fillable = [
        'nombre',
        'categoria',
        'precio',
        'stock',
        'stock_minimo',
        'imagen',
        'estado'
    ];

    // Conversión de tipos de datos.
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'stock_minimo' => 'integer',
        ];
    }
}

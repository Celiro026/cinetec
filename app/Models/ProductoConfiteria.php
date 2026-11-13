
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoConfiteria extends Model
{
    // Nombre de la tabla en la base de datos.
    protected $table = 'productos_confiteria';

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

    // Convierte los campos a sus tipos correspondientes.
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'stock_minimo' => 'integer',
        ];
    }
}

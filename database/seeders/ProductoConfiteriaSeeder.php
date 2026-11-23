<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductoConfiteria;

class ProductoConfiteriaSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // Productos que ya existen en la base de datos
            [
                'nombre' => 'Gaseosa Inka Kola',
                'categoria' => 'Bebidas',
                'precio' => 6.00,
                'stock' => 42,
                'stock_minimo' => 9,
                'imagen' => 'img/confiteria/inkakola_normalizada.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Gaseosa Pepsi',
                'categoria' => 'Bebidas',
                'precio' => 8.00,
                'stock' => 97,
                'stock_minimo' => 10,
                'imagen' => 'img/confiteria/pepsi_normalizada.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Canchita Salada',
                'categoria' => 'Canchita',
                'precio' => 7.50,
                'stock' => 38,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/canchita_salada.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Canchita dulce',
                'categoria' => 'Canchita',
                'precio' => 8.00,
                'stock' => 18,
                'stock_minimo' => 0,
                'imagen' => 'img/confiteria/canchitadulce.png',
                'estado' => 'activo',
            ],

            // Nuevos productos
            [
                'nombre' => 'Gaseosa Coca-Cola',
                'categoria' => 'Bebidas',
                'precio' => 3.50,
                'stock' => 50,
                'stock_minimo' => 10,
                'imagen' => 'img/confiteria/coca-cola.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Agua mineral',
                'categoria' => 'Bebidas',
                'precio' => 2.00,
                'stock' => 50,
                'stock_minimo' => 10,
                'imagen' => 'img/confiteria/agua-mineral.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Nachos con queso',
                'categoria' => 'Snacks',
                'precio' => 10.00,
                'stock' => 30,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/nachos-queso.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Hot Dog clásico',
                'categoria' => 'Snacks',
                'precio' => 6.00,
                'stock' => 30,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/hot-dog.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Chocolate Sublime',
                'categoria' => 'Golosinas',
                'precio' => 3.50,
                'stock' => 40,
                'stock_minimo' => 8,
                'imagen' => 'img/confiteria/sublime.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Gomitas trululu',
                'categoria' => 'Golosinas',
                'precio' => 4.00,
                'stock' => 40,
                'stock_minimo' => 8,
                'imagen' => 'img/confiteria/gomitas.png',
                'estado' => 'activo',
            ],
        ];

        foreach ($productos as $producto) {
            ProductoConfiteria::updateOrCreate(
                ['nombre' => $producto['nombre']],
                $producto
            );
        }
    }
}

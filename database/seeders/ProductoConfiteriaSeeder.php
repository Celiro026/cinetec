<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductoConfiteria;

class ProductoConfiteriaSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // BEBIDAS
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

            // CANCHITAS: PRESENTACIÓN MEDIANA
            [
                'nombre' => 'Canchita Salada mediana',
                'categoria' => 'Canchita',
                'precio' => 10.00,
                'stock' => 38,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/canchita_salada.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Canchita dulce mediana',
                'categoria' => 'Canchita',
                'precio' => 11.00,
                'stock' => 18,
                'stock_minimo' => 0,
                'imagen' => 'img/confiteria/canchitadulce.png',
                'estado' => 'activo',
            ],

            // CANCHITAS DULCES
            [
                'nombre' => 'Canchita dulce pequeña',
                'categoria' => 'Canchita',
                'precio' => 8.00,
                'stock' => 30,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/canchita_dulce_pequeña.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Canchita dulce grande',
                'categoria' => 'Canchita',
                'precio' => 16.00,
                'stock' => 30,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/canchita_dulce_grande.png',
                'estado' => 'activo',
            ],

            // CANCHITAS SALADAS
            [
                'nombre' => 'Canchita salada pequeña',
                'categoria' => 'Canchita',
                'precio' => 7.00,
                'stock' => 30,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/canchita_salada_pequeña.png',
                'estado' => 'activo',
            ],
            [
                'nombre' => 'Canchita salada grande',
                'categoria' => 'Canchita',
                'precio' => 15.00,
                'stock' => 30,
                'stock_minimo' => 5,
                'imagen' => 'img/confiteria/canchita_salada_grande.png',
                'estado' => 'activo',
            ],

            // SNACKS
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

            // GOLOSINAS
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

        // Registrar o actualizar productos
        foreach ($productos as $producto) {
            ProductoConfiteria::updateOrCreate(
                ['nombre' => $producto['nombre']],
                $producto
            );
        }

        // Desactivar las canchitas antiguas
        ProductoConfiteria::whereIn('nombre', [
            'Canchita dulce',
            'Canchita Salada',
        ])->update(['estado' => 'inactivo']);
    }
}

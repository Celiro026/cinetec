<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdministradorSeeder::class,
            PeliculaSeeder::class,
            SalaSeeder::class,
            FuncionSeeder::class,
            ProductoConfiteriaSeeder::class,
        ]);
    }
}
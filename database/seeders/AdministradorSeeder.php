<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        // Crear el rol de administrador si no existe
        $rol = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        // Crear el usuario administrador si no existe
        $usuario = User::firstOrCreate(
            ['email' => 'admin@cinetec.test'],
            [
                'name' => 'Administrador CineTec',
                'password' => 'Admin2026',
            ]
        );

        // Asignar el rol al usuario
        $usuario->assignRole($rol);
    }
}
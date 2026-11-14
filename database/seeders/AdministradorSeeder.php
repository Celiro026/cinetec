<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        // Crear los dos roles de CineTec si no existen.
        $administrador = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        Role::firstOrCreate([
            'name' => 'Cliente',
            'guard_name' => 'web',
        ]);

        // Crear una cuenta administradora de prueba.
        $usuario = User::firstOrCreate(
            ['email' => 'admin@cinetec.test'],
            [
                'name' => 'Administrador CineTec',
                'password' => 'Admin2026',
            ]
        );

        // Asignar el rol Administrador.
        $usuario->assignRole($administrador);
    }
}

<?php

namespace App\Models;

// Laboratorio 12: modelo de usuario con Eloquent.
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


// Spatie: permite asignar y comprobar roles.
use Spatie\Permission\Traits\HasRoles;

// Campos permitidos para crear o actualizar usuarios.
#[Fillable(['name', 'email', 'password'])]

// Ocultar la contraseña y el token al convertir los datos.
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */

    // Funcionalidades del modelo de usuario.
    use HasFactory, Notifiable, HasRoles;

    // Conversión automática de atributos.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',

            // Laravel almacena la contraseña con hash.
            'password' => 'hashed',
        ];
    }
}

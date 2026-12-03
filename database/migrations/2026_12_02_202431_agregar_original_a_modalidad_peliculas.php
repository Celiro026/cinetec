
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Permitir tres modalidades para las películas.
        DB::statement("
            ALTER TABLE peliculas
            MODIFY modalidad
            ENUM('doblada', 'subtitulada', 'original')
            NOT NULL DEFAULT 'doblada'
        ");
    }

    public function down(): void
    {
        // Evitar revertir si existen películas originales.
        if (DB::table('peliculas')
            ->where('modalidad', 'original')
            ->exists()) {

            throw new \RuntimeException(
                'Existen películas con modalidad original.'
            );
        }

        // Restaurar las modalidades anteriores.
        DB::statement("
            ALTER TABLE peliculas
            MODIFY modalidad
            ENUM('doblada', 'subtitulada')
            NOT NULL DEFAULT 'doblada'
        ");
    }
};

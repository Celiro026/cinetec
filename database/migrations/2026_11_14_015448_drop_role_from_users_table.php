
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Se ejecuta al aplicar la migración.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Eliminar la columna antigua de roles.
            $table->dropColumn('role');

        });
    }

    // Permite revertir esta migración.
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Restaurar la columna anterior si se revierte.
            $table->enum('role', [
                'cliente',
                'administrador'
            ])->default('cliente');

        });
    }
};

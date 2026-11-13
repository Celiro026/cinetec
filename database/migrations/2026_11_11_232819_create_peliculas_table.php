<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peliculas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->text('sinopsis');
            $table->string('genero', 50);
            $table->integer('duracion'); // en minutos
            $table->string('director', 100)->nullable();
            $table->string('clasificacion', 20);
            $table->string('idioma', 30)->default('Español');
            $table->enum('modalidad', ['doblada', 'subtitulada'])->default('doblada');
            $table->date('fecha_estreno')->nullable();
            $table->string('imagen_poster')->nullable();
            $table->enum('estado', ['activa', 'inactiva'])->default('activa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peliculas');
    }
};

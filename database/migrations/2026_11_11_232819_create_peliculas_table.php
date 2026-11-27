<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;//plano de la tabla
use Illuminate\Support\Facades\Schema;//constructor de la tabla

//php artisan make:migration create_peliculas_table
return new class extends Migration
{
    public function up(): void //lo que se hace al ejecutar migrate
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

    public function down(): void //como se deshace
    {
        Schema::dropIfExists('peliculas');
    }
};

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
        Schema::create('detalle_entradas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->onDelete('cascade');
            $table->foreignId('funcion_id')->constrained('funciones')->onDelete('cascade');
            $table->string('asiento', 10); // Ej: A1, D4
            $table->decimal('precio_unitario', 8, 2);
            $table->string('qr_codigo', 100)->unique();
            $table->enum('estado', ['vigente', 'utilizada'])->default('vigente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_entradas');
    }
};

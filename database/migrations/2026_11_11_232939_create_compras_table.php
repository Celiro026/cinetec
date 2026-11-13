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
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('metodo_pago', ['yape', 'plin', 'tarjeta']);
            $table->decimal('total_entradas', 8, 2)->default(0.00);
            $table->decimal('total_confiteria', 8, 2)->default(0.00);
            $table->decimal('monto_total', 8, 2);
            $table->enum('estado', ['pagada', 'anulada', 'devuelta'])->default('pagada');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};

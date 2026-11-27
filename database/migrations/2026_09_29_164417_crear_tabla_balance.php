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
        Schema::create('balance', function (Blueprint $table) {
            $table->id();

            // 🔑 Relación con entrega
            $table->foreignId('entrega_id')
                ->constrained()
                ->onDelete('cascade');

                  // 🔑 Relación con gastos
            $table->foreignId('gasto_id')
                ->constrained()
                ->onDelete('cascade');
            

            $table->date('fecha');
            $table->decimal('ganancia_neta', total: 10, places: 2);
            $table->enum('estado', ['vigente', 'pendiente', 'finalizado'])->default('vigente');

            // Relación con tabla usuarios
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps(); 
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balance');
    }
};

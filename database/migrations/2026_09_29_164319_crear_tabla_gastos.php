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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
            $table->string('descripcion');
            $table->decimal('monto', total: 10, places: 2);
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
        Schema::dropIfExists('gastos');
    }
};

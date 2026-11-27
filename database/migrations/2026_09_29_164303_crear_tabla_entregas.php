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
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_abierta');
            $table->decimal('inversion', total: 10, places: 2)->default(0);;
            $table->decimal('pesoE', total: 8, places: 2)->nullable()->comment('Peso Final real');
            $table->decimal('pesoF', total: 8, places: 2)->nullable()->comment('Peso Final real');
            $table->decimal('ley', total: 4, places: 4)->nullable()->comment('Peso Final real');
            $table->decimal('venta', total: 10, places: 2)->default(0)->nullable()->comment('Peso Final real');
            $table->decimal('ganancia', total: 10, places: 2)->default(0)->nullable()->comment('Peso Final real');
            $table->date('fecha_cierre')->nullable()->comment('Peso Final real');
            $table->string('obs')->nullable()->comment('Peso Final real');
            $table->enum('estado', ['vigente', 'entregado', 'pendiente', 'dividido', 'cerrado'])->default('entregado');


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
        Schema::dropIfExists('entregas');
    }
};

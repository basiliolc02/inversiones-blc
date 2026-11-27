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
        Schema::create('compra_mayors', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_operacion');
            $table->decimal('onza_inicio', total: 10, places: 2);
            $table->decimal('onza_cierre', total: 10, places: 2);      
            $table->decimal('dolar', total: 8, places: 2);       
            $table->decimal('descuento', total: 6, places: 4)->default(0);
            $table->decimal('proconzaC', total: 10, places: 2);
            $table->decimal('peso_total', total: 8, places: 2)->default(0);
            $table->decimal('monto_adelanto', 12, 2)->default(0)->default(0);
            $table->decimal('monto_saldo', 12, 2)->default(0)->default(0);
            $table->decimal('monto_final', 12, 2)->default(0)->default(0); 
            $table->decimal('fino_total', total: 10, places: 2)->default(0);
            $table->string('obs');
            $table->enum('estado', ['aperturado', 'pendiente', 'cerrado'])->default('aperturado');

            // Relación con tabla clientes
            $table->foreignId('cliente_id')
                ->constrained()
                ->onDelete('cascade');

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
        Schema::dropIfExists('compra_mayors');
  
    }
};


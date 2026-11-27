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

        Schema::create('onza', function (Blueprint $table) {
            $table->id();

            // Valores que vienen de tu formulario
            $table->decimal('onza', total: 10, places: 2);      // ONZA — ampliamos a 10 dígitos
            $table->decimal('dolar', total: 8, places: 2);       // TIPO DE CAMBIO — más espacio
            $table->decimal('descuento', total: 6, places: 4);   // DESCUENTO %

            // Valor fijo por defecto
            $table->decimal('formula', total: 10, places: 4)->default(31.1035); // gramos por onza ✅

            // Relación con usuario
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
        Schema::dropIfExists('onza');
    }
};

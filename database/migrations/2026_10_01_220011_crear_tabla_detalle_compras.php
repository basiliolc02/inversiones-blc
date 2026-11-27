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
        Schema::create('detalle_compras', function (Blueprint $table) {
            $table->id();
            $table->decimal('peso', total: 8, places: 2);
            $table->decimal('ley', total: 4, places: 4);
            $table->decimal('fino', total: 10, places: 2)->default(0);
            //$table->decimal('proconzaC', total: 10, places: 2);
            $table->decimal('sub_total', 12, 2)->default(0)->default(0);

            // 🔑 Relación con compra_maroys
            $table->foreignId('compra_mayor_id')
                ->constrained()
                ->onDelete('cascade');

            // Relación con tabla usuarios
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            //peso ley fino proconza total
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_compras');
    }
};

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
        Schema::create('entregas_persobal', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_abierta');
            $table->decimal('inversion', total: 10, places: 2)->default(0);;
            $table->decimal('pesoE', total: 8, places: 2);
            $table->decimal('pesoF', total: 8, places: 2);
            $table->decimal('ley', total: 4, places: 4);
            $table->decimal('venta', total: 10, places: 2)->default(0);
            $table->decimal('ganancia', total: 10, places: 2)->default(0);
            $table->decimal('bonos', total: 10, places: 2)->default(0);
            $table->decimal('ganancia_total', total: 10, places: 2)->default(0);
            $table->date('fecha_cierre');
            $table->enum('tipo_entrega', ['personal', 'socio'])->default('personal');
            $table->string('obs');
            $table->enum('estado', ['vigente', 'entregado', 'pendiente', 'dividido', 'finalizado'])->default('entregado');


            // Relación con tabla usuarios
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps();
        });

        Schema::create('compras_personal', function (Blueprint $table) {
            $table->id(); // Clave primaria automática

            $table->date('fecha');
            $table->decimal('pesoC', total: 8, places: 2);
            $table->decimal('precio_gramo', total: 10, places: 2);
            $table->decimal('total_compra', total: 10, places: 2);
            $table->decimal('pesoR', total: 10, places: 2);
            $table->decimal('residuos', total: 2, places: 2);
            $table->string('obs');
            $table->enum('estado', ['vigente', 'entregado', 'pendiente', 'dividido', 'finalizado'])->default('vigente');

            // 🔑 Relación con Grupo
            $table->foreignId('entrega_id')
                ->constrained()
                ->onDelete('cascade');

            // Relación con tabla usuarios
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps(); // created_at y updated_at
        });

        Schema::create('gastos_personal', function (Blueprint $table) {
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
        Schema::dropIfExists('entregas_persobal');
        Schema::dropIfExists('compras_personal');
        Schema::dropIfExists('gastos_personal');
    }
};

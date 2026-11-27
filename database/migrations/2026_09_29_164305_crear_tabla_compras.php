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
            $table->id(); // Clave primaria automática

            $table->foreignId('grupo_id')
                ->nullable() // temporalmente nullable si aún no usas grupos
                ->constrained('grupo')
                ->onDelete('cascade');
            $table->dateTime('fecha_operacion');
            $table->decimal('pesoC', total: 8, places: 2);
            $table->decimal('precio_gramo', total: 10, places: 2);
            $table->decimal('total_compra', total: 10, places: 2);
            $table->decimal('pesoR', total: 10, places: 2)->nullable();
            $table->decimal('residuos', total: 2, places: 2)->nullable();
            $table->decimal('onza', total: 12, places: 2)->nullable();
            $table->decimal('ley', total: 4, places: 4)->nullable();
            $table->decimal('descuento', 10, 2)->nullable();
            $table->decimal('ley_peso', total: 10, places: 2)->nullable();
            $table->string('obs')->nullable();
            $table->enum('estado', ['vigente', 'entregado', 'pendiente', 'dividido', 'cerrado'])->default('vigente');

            $table->foreignId('cliente_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null')->after('grupo_id');

            // 🔑 Relación con Grupo
            $table->foreignId('entrega_id')
                ->nullable() // inicialmente null, se asigna al crear la entrega
                ->constrained()
                ->onDelete('set null');

            // Relación con tabla usuarios
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps(); // created_at y updated_at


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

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
        Schema::create('terrenos', function (Blueprint $table) {
            $table->id();
            $table->string('manzana', 10); // Requisito: Identificación de Manzana
            $table->string('lote', 10);    // Requisito: Número de Lote
            $table->decimal('area_m2', 8, 2); // Requisito: Área en m²
            
            $table->decimal('precio_m2', 8, 2);
            $table->decimal('precio_total', 10, 2);
            $table->string('estado', 50)->default('Disponible'); // Disponible/Vendido/Reservado
            $table->string('ruta_foto_principal')->nullable(); // Para el listado
            $table->timestamps();

            $table->unique(['manzana', 'lote']); // Combinación única
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terrenos');
    }
};

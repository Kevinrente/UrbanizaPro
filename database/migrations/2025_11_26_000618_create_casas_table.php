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
        Schema::create('casas', function (Blueprint $table) {
            $table->id();
            $table->string('modelo', 100);
            $table->string('direccion')->nullable();
            
            // Datos Técnicos (Requisito)
            $table->integer('cuartos');
            $table->decimal('banos', 3, 1); // Permite 2.5 baños
            $table->decimal('area_construccion_m2', 8, 2);
            
            // Precios y Estado
            $table->decimal('precio_total', 10, 2);
            $table->string('estado', 50)->default('Disponible');
            
            // Galería de Fotos (JSON para múltiples rutas)
            $table->json('ruta_fotos_json')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('casas');
    }
};

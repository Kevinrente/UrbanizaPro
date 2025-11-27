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
        Schema::create('financiamientos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_plan', 100);
            $table->text('descripcion')->nullable();
            $table->decimal('tasa_interes', 5, 3); // Ej: 8.50%
            $table->integer('plazo_maximo_meses'); // Ej: 240 meses
            $table->decimal('monto_minimo', 10, 2);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financiamientos');
    }
};

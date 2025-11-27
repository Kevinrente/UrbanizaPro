<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            // Aseguramos que 'foto_principal' pueda ser una ruta de propiedad
            $table->string('foto_principal')->nullable()->after('contenido');            
            // Nuevos campos para vincular a la propiedad
            $table->string('tipo_propiedad')->nullable(); // 'Terreno' o 'Casa'
            $table->unsignedBigInteger('propiedad_id')->nullable(); // ID de la propiedad
        });
    }

    public function down(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            $table->dropColumn(['foto_principal', 'tipo_propiedad', 'propiedad_id']);
        });
    }
};

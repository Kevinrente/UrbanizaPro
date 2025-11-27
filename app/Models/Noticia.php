<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'contenido',
        'foto_principal', // Asegúrate de que exista
        'fecha_publicacion',
        'es_publicado',
        'tipo_propiedad', // Añadir
        'propiedad_id',   // Añadir
    ];
    
    // SOLUCIÓN CLAVE: Convertir la columna a un objeto de fecha
    protected $casts = [
        'fecha_publicacion' => 'date', 
    ];

    // ...
}
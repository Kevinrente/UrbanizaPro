<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Casa extends Model
{
    protected $fillable = ['modelo', 'direccion', 'cuartos', 'banos', 'area_construccion_m2', 'precio_total', 'estado', 'ruta_fotos_json'];
    protected $casts = [
        'banos' => 'decimal:1', // Para 2.5 baños
        'area_construccion_m2' => 'decimal:2',
        'precio_total' => 'decimal:2',
        'ruta_fotos_json' => 'array', // Esto convierte el campo JSON a un array PHP
    ];
}

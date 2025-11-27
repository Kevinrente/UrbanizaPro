<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terreno extends Model
{
    // app/Models/Terreno.php
    // Asegurar que el área y precio sean decimales
    protected $fillable = ['manzana', 'lote', 'area_m2', 'precio_m2', 'precio_total', 'estado', 'ruta_foto_principal'];
    protected $casts = [
        'area_m2' => 'decimal:2',
        'precio_m2' => 'decimal:2',
        'precio_total' => 'decimal:2',
    ];
}

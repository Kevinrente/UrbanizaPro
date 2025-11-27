<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financiamiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_plan',
        'descripcion',
        'tasa_interes',
        'plazo_maximo_meses', // Renombramos a 'plazo_maximo_meses' por consistencia
        'monto_minimo',
        'activo',
    ];
    
    // Convertir tasas a formato float para uso en cálculos
    protected $casts = [
        'tasa_interes' => 'decimal:3', // 5,3: 5 dígitos en total, 3 después del punto decimal
        'plazo_maximo_meses' => 'integer',
        'monto_minimo' => 'decimal:2',
        'activo' => 'boolean',
    ];
}
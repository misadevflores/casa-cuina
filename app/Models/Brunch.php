<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brunch extends Model
{
    /**
     * Atributos que se pueden asignar masivamente.
     * He actualizado los nombres para que coincidan con la migración de MySQL
     * y el sistema de ordenamiento de Filament.
     */
    protected $fillable = [
        'name',
        'phone',
        'amount',   // Sustituye a 'amount' (más claro para comensales)
        'service_type', // Sustituye a 'type'
        'date_branch',  // Sustituye a 'date_branch'
        'start_time',   // Sustituye a 'time_branch'
        'end_time',     // Añadido para cierre de evento
        'price',
        'note',
        'whatsapp_text', // El campo JSON que guarda adultos, niños, total, etc.
    ];

    /**
     * Casting de atributos.
     * Esto es vital para que Laravel convierta el JSON de la DB 
     * en un array de PHP automáticamente.
     */
    protected $casts = [
        'date_branch'  => 'date',
        'price'        => 'decimal:2',
        'amount'   => 'integer',

    ];
}

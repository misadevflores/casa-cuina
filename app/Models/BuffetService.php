<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuffetService extends Model
{
    //
    protected $table = 'buffet_services_api';
    /**
     * Los atributos que se pueden asignar de forma masiva.
     */
    protected $fillable = [
        'type',
        'start_time',
        'end_time',
        'starting_quantity',
        'ending_quantity',
        'exception_status',
        'is_active',
        'status',
    ];  
     /**
     * Los atributos que deben ser convertidos a tipos nativos.
     */ 
    protected $casts = [
       'exception_status' => 'boolean',
        'is_active' => 'boolean',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'starting_quantity' => 'integer',
        'ending_quantity' => 'integer',
    ];
}

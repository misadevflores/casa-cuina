<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Brunch extends Model
{
    /**
     * Atributos que se pueden asignar masivamente.
     * He actualizado los nombres para que coincidan con la migración de MySQL
     * y el sistema de ordenamiento de Filament.
     */
    protected $fillable = [
        'code',
        'name',
        'phone',
        'amount',   //  'amount' (más claro para comensales)
        'service_type', 
        'date_branch',  
        'start_time',  
        'end_time',    
        'price',
        'note',
        'voucher_path',
        'status',
        'whatsapp_text', // El campo JSON que guarda adultos, niños, total, etc.
        'adults',
        'children', 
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
        'whatsapp_text' => 'array',

    ];


   protected static function booted()
    {
        static::creating(function ($brunch) {
            // Usamos un rango de 1000 a 9999 (4 dígitos) para garantizar 9,000 combinaciones
            $numero = rand(1000, 9999);
            $brunch->code = 'BRX-' . $numero;
            
            // Verificación de unicidad: Nunca saldrá del bucle hasta hallar uno libre
            while (self::where('code', $brunch->code)->exists()) {
                $numero = rand(1000, 9999);
                $brunch->code = 'BRX-' . $numero;
            }
        });
    }

    /**
     * Accessor para determinar si este registro es el más reciente.
     * Compara el ID del registro actual con el ID máximo en la tabla.
     */
    public function getIsLatestAttribute(): bool
    {
        return $this->id === static::max('id');
    }
}

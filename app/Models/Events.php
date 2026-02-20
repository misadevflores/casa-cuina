<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Events extends Model
{
    protected $fillable = [
        'name', 'phone', 'event', 'date',
        'check_list', 'amount_guests', 'start_time', 'end_time', 'note', 'amount'
    ];
                      
    protected $casts = [
        'check_list' => 'array',
    ];

    /**
     * Accessor para determinar si este registro es el más reciente.
     */
    public function getIsLatestAttribute(): bool
    {
        return $this->id === static::max('id');
    }

    protected static function booted()
    {
        static::creating(function ($eventos) {
            // Generamos un número aleatorio de 4 dígitos para minimizar colisiones
            $numeroAleatorio = rand(1000, 9999);
            $eventos->code = 'EX-' . $numeroAleatorio;
            
            // Verificación estricta de unicidad
            // El bucle seguirá buscando hasta encontrar un número que no exista en la BD
            while (self::where('code', $eventos->code)->exists()) {
                $numeroAleatorio = rand(1000, 9999);
                $eventos->code = 'EX-' . $numeroAleatorio;
            }
        });
    }
}

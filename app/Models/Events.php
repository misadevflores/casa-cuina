<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    //
    protected $fillable = [
        'nombre', 'celular', 'cantidad', 'evento', 'fecha',
        'check_list', 'cantidad_guests', 'incio_time', 'end_time'
    ];
}

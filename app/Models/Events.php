<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    protected $fillable = [
        'name', 'phone', 'amount', 'event', 'date',
        'check_list', 'amount_guests', 'start_time', 'end_time'
    ];
                      
    protected $casts = [
        'check_list' => 'array',
    ];
}

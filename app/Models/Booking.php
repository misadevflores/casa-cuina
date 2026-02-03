<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    protected $fillable = [
        'guest_count',
        'booking_date',
        'booking_time',
        'customer_name',
        'phone_number',
        'notes',
        'status',
        'in_person',
    ];
}

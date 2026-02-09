<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\BookingObserver;

class Booking extends Model
{
    protected $fillable = [
        'codigo',
        'guest_count',
        'booking_date',
        'booking_time',
        'customer_name',
        'phone_number',
        'notes',
        'status',
        'in_person',
    ];

    // ESTO ES LO QUE FALTA PARA EVITAR EL ERROR 500
    protected $casts = [
        'booking_date' => 'date',
    ];
    protected static function booted()
    {
        // static::observe(BookingObserver::class); // Commented out to prevent duplication and warnings
    }
}

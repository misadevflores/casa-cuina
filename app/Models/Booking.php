<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\BookingObserver;

class Booking extends Model
{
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

    protected static function booted()
    {
        static::observe(BookingObserver::class);
    }
}

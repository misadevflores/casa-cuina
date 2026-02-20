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

    protected $casts = [
        'booking_date' => 'date',
    ];
    
    protected static function booted()
    {
        // static::observe(BookingObserver::class);
    }

    /**
     * Accessor para determinar si este registro es el más reciente.
     */
    public function getIsLatestAttribute(): bool
    {
        return $this->id === static::max('id');
    }
}

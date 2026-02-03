<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Booking::create([
            'guest_count' => 4,
            'booking_date' => '2024-02-10',
            'booking_time' => '19:00:00',
            'customer_name' => 'Juan Pérez',
            'phone_number' => '123456789',
            'notes' => 'Cumpleaños',
            'status' => 'confirmado',
            'in_person' => true,
        ]);

        \App\Models\Booking::create([
            'guest_count' => 2,
            'booking_date' => '2024-02-11',
            'booking_time' => '20:00:00',
            'customer_name' => 'María García',
            'phone_number' => '987654321',
            'notes' => 'Cena romántica',
            'status' => 'pendiente',
            'in_person' => false,
        ]);

        \App\Models\Booking::create([
            'guest_count' => 6,
            'booking_date' => '2024-02-12',
            'booking_time' => '18:30:00',
            'customer_name' => 'Carlos López',
            'phone_number' => '555666777',
            'notes' => 'Reunión familiar',
            'status' => 'cancelado',
            'in_person' => true,
        ]);
    }
}

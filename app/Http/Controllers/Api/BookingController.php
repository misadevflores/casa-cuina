<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    //
    public function store(Request $request)
    {
        // 1. Validar los datos que vienen de Vue.js
        $validated = $request->validate([
            'guest_count'   => 'required|integer|min:1',
            'booking_date'  => 'required|date',
            'booking_time'  => 'required',
            'customer_name' => 'required|string|max:255',
            'phone_number'  => 'required|string|max:50',
            'notes'         => 'nullable|string|max:500',
        ]);

        // 2. Crear la reserva
        $booking = Booking::create($validated);

        // 3. Retornar respuesta al frontend
        return response()->json([
            'message' => 'Reserva creada con éxito',
            'data'    => $booking
        ], 210);
    }
}

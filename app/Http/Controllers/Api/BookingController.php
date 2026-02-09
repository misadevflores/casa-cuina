<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService; // Importar el servicio
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar los datos que vienen de Vue.js
        $validated = $request->validate([
            'codigo'        => 'required|string|max:5|unique:bookings,codigo',
            'guest_count'   => 'required|integer|min:1',
            'booking_date'  => 'required|date',
            'booking_time'  => 'required',
            'customer_name' => 'required|string|max:255',
            'phone_number'  => 'required|string|max:50',
            'notes'         => 'nullable|string|max:500',
        ]);

        // 2. Crear la reserva
        $booking = Booking::create($validated);

        // 3. ENVIAR WHATSAPP (AQUÍ ESTÁ EL TRUCO)
        // Usamos try-catch para que si falla la API de WhatsApp, la reserva NO se detenga
        $whatsappSent = false;
        try {
            app(WhatsAppService::class)->notificarReserva($booking);
            $whatsappSent = true;
        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp desde API: " . $e->getMessage());
        }

        // 4. Retornar respuesta al frontend
        // Nota: He cambiado el código 210 por 201 (Created), que es el estándar
        return response()->json([
            'message' => 'Reserva creada con éxito',
            'send_wp' => $whatsappSent,
            'data'    => $booking
        ], 201);
    }
}
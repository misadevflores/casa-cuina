<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Events;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService;

class EventController extends Controller
{
    public function index()
    {
        $events = Events::all();
        return response()->json($events);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:10',
            'amount' => 'nullable|integer',
            'event' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'check_list' => 'nullable|array',
            'amount_guests' => 'nullable|integer',
            'start_time' => 'nullable|date_format:H:i:s',
            'end_time' => 'nullable|date_format:H:i:s',
        ]);

        $event = Events::create($validated);

        // Send WhatsApp notification
        $whatsappSent = false;
        try {
            app(WhatsAppService::class)->notificarEvento($event);
            $whatsappSent = true;
        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp desde API: " . $e->getMessage());
        }

        return response()->json([
            'message' => 'Evento creado con éxito',
            'send_wp' => $whatsappSent,
            'data' => $event
        ], 201);
    }
}

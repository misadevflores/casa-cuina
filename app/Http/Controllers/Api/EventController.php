<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Events;
use Illuminate\Http\Request;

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
            'check_list' => 'nullable|string',
            'amount_guests' => 'nullable|integer',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
        ]);

        $event = Events::create($validated);

        return response()->json([
            'message' => 'Evento creado con éxito',
            'data' => $event
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventService;
use Illuminate\Http\Request;

class EventServiceController extends Controller
{
    public function index()
    {
        $eventServices = EventService::all();
        return response()->json($eventServices);
    }

    public function show($id)
    {
        $eventService = EventService::findOrFail($id);
        return response()->json($eventService);
    }
}

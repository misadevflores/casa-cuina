<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventChecklist;
use Illuminate\Http\Request;

class EventChecklistController extends Controller
{
    public function index()
    {
        $eventChecklists = EventChecklist::all();
        return response()->json($eventChecklists);
    }

    public function show($id)
    {
        $eventChecklist = EventChecklist::findOrFail($id);
        return response()->json($eventChecklist);
    }
}

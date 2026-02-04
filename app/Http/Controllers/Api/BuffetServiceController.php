<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BuffetService;
use Illuminate\Http\Request;

class BuffetServiceController extends Controller
{
    public function index()
    {
        $buffetServices = BuffetService::all();
        return response()->json($buffetServices);
    }

    public function show($id)
    {
        $buffetService = BuffetService::findOrFail($id);
        return response()->json($buffetService);
    }
}

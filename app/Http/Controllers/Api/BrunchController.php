<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brunch;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Services\WhatsAppService;

class BrunchController extends Controller
{
    public function index()
    {
        $brunches = Brunch::all();
        return response()->json($brunches);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20', // Validado como string por seguridad
            'amount'         => 'nullable|integer|max:99999',
            'service_type'   => 'nullable|string|max:255',
            'date_branch'    => 'nullable|date',
            'start_time'     => 'nullable|date_format:H:i:s',
            'end_time'       => 'nullable|date_format:H:i:s',
            'price'          => 'nullable|numeric',
            'note'           => 'nullable|string',
            'whatsapp_text'  => 'nullable|array',
        ]);

        $brunch = Brunch::create($validated);

        // Send WhatsApp notification synchronously but without delay
        $whatsappSent = false;
        try {
            app(WhatsAppService::class)->notificarBrunch($brunch);
            $whatsappSent = true;
        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp desde API: " . $e->getMessage());
        }

        return response()->json([
            'message' => 'Brunch creado con éxito',
            'send_wp' => $whatsappSent,
            'data' => $brunch
        ], 201);
    }

    public function show($id)
    {
        $brunch = Brunch::findOrFail($id);
        return response()->json($brunch);
    }

    public function update(Request $request, $id)
    {
        $brunch = Brunch::findOrFail($id);
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20', // Validado como string por seguridad
            'amount'         => 'nullable|integer|max:99999',
            'service_type'   => 'nullable|string|max:255',
            'date_branch'    => 'nullable|date',
            'start_time'     => 'nullable|date_format:H:i:s',
            'end_time'       => 'nullable|date_format:H:i:s',
            'price'          => 'nullable|numeric',
            'note'           => 'nullable|string',
            'whatsapp_text'  => 'nullable|array',
        ]);

        $brunch->update($validated);

        return response()->json([
            'message' => 'Brunch actualizado con éxito',
            'data' => $brunch
        ]);
    }

    public function destroy($id)
    {
        $brunch = Brunch::findOrFail($id);
        $brunch->delete();

        return response()->json([
            'message' => 'Brunch eliminado con éxito'
        ]);
    }
}

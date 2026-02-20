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
        // Ordenar por los más recientes suele ser mejor para la API
        $brunches = Brunch::orderBy('created_at', 'desc')->get();
        return response()->json($brunches);
    }

   public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'amount'         => 'required|integer|min:1|max:99999',
            'service_type'   => 'required|string|max:255',
            'date_branch'    => 'required|date',
            'start_time'     => 'required', 
            'end_time'       => 'nullable',
            'price'          => 'nullable|numeric',
            'note'           => 'nullable|string',
            
            // Campos de Control
            'status'         => 'nullable|string|in:pending,waiting_payment,paid,confirmed', 
            'whatsapp_text'  => 'nullable|array', 
            'voucher_path'   => 'nullable|string',
        ]);

        // Aseguramos valores por defecto si la API no los envía
        if (!isset($validated['status'])) {
            $validated['status'] = 'pending';
        }
        
        if (!isset($validated['whatsapp_text'])) {
            $validated['whatsapp_text'] = ['paso' => 'inicio'];
        }

        // El 'code' se generará automáticamente en el Booted del Modelo
        $brunch = Brunch::create($validated);

        // Notificación de WhatsApp
        $whatsappSent = false;
        try {
            // Usamos el servicio para disparar el primer mensaje del bot
            app(WhatsAppService::class)->notificarBrunch($brunch);
            $whatsappSent = true;
        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp desde API: " . $e->getMessage());
        }

        return response()->json([
            'message' => 'Brunch creado con éxito',
            'code'    => $brunch->code, // Devolvemos el código generado para el frontend
            'send_wp' => $whatsappSent,
            'data'    => $brunch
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
            'phone'          => 'required|string|max:20',
            'amount'         => 'required|integer|min:1|max:99999',
            'service_type'   => 'required|string|max:255',
            'date_branch'    => 'required|date',
            'start_time'     => 'required', // A veces el formato H:i:s es estricto, puedes dejarlo como string o date_format:H:i
            'end_time'       => 'nullable',
            'price'          => 'nullable|numeric',
            'note'           => 'nullable|string',
            
            // NUEVOS CAMPOS
            'status'         => 'nullable|string|in:pending,waiting_payment,paid,confirmed', 
            'whatsapp_text'  => 'nullable|array', // Lo validamos como array porque enviaremos un JSON
            'voucher_path'   => 'nullable|string',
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

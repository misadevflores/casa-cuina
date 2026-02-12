<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WhatsAppService;
use App\Models\Brunch;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request) 
    {
        $data = $request->all();
        
        // 1. Extraer el texto del mensaje con seguridad
        $mensajeRaw = $data['data']['message']['conversation'] 
                   ?? $data['data']['message']['extendedTextMessage']['text'] 
                   ?? '';
                   
        $mensaje = trim(mb_strtolower($mensajeRaw));
        $remoteJid = $data['data']['key']['remoteJid'] ?? null;

        if (!$remoteJid) return response()->json(['status' => 'no_jid']);

        $phoneFull = preg_replace('/\D/', '', $remoteJid);
        $phoneShort = substr($phoneFull, -8); 

        // 2. Buscar el registro del Brunch
        $brunch = Brunch::where('phone', 'LIKE', "%$phoneShort%")->orderBy('created_at', 'desc')->first();
        if (!$brunch) return response()->json(['status' => 'no_record']);

        $whatsAppService = new WhatsAppService();
        $estado = json_decode($brunch->note, true) ?: ['paso' => 'inicio'];
        $limiteMaximo = (int)$brunch->amount;

        // --- PASO 1: ACTIVACIÓN CON "SI" ---
        if ($mensaje === 'si' && $estado['paso'] === 'inicio') {
            // Guardamos el paso y una marca de tiempo
            $brunch->update([
                'note' => json_encode(['paso' => 'esperando_adultos', 't' => time()])
            ]);

            $whatsAppService->enviarMensajeBot($phoneFull, "¡Excelente! 👋 Tu reserva es para *{$limiteMaximo} personas*.\n\n¿Cuántos de ellos son *ADULTOS*?\n_(Responde solo el número)_");
            
            // TERMINAR AQUÍ. No permitimos que procese nada más en esta ejecución.
            return response()->json(['status' => 'pregunta_enviada']);
        }

        // --- PASO 2: PROCESAR LA RESPUESTA NUMÉRICA ---
        if ($estado['paso'] === 'esperando_adultos') {
            
            // FILTRO 1: Si el mensaje es "si" o está vacío, IGNORES TOTALMENTE.
            if ($mensaje === 'si' || empty($mensaje)) {
                return response()->json(['status' => 'esperando_entrada_real']);
            }

            // FILTRO 2: Extraer solo números. 
            $soloNum = preg_replace('/\D/', '', $mensaje);
            
            // SI NO HAY NÚMEROS EN EL MENSAJE, NO HACEMOS NADA. 
            // Esto evita que el bot se responda a sí mismo o se salte pasos con texto basura.
            if ($soloNum === '') {
                return response()->json(['status' => 'entrada_no_numerica_ignorada']);
            }

            $adultos = (int)$soloNum;

            // FILTRO 3: Validación de cantidad
            if ($adultos > $limiteMaximo) {
                $whatsAppService->enviarMensajeBot($phoneFull, "⚠️ La cantidad ({$adultos}) supera tu reserva de {$limiteMaximo}. ¿Cuántos adultos son?");
                return response()->json(['status' => 'error_cantidad']);
            }

            // --- SI PASÓ TODOS LOS FILTROS, RECIÉN CALCULAMOS ---
            $ninos = $limiteMaximo - $adultos;
            $totalBs = ($adultos * 125) + ($ninos * 80);

            // Cerramos el estado para evitar que vuelva a entrar aquí
            $brunch->update([
                'note' => json_encode(['paso' => 'finalizado'])
            ]);

            $resumen = "✅ *RESUMEN DE TU PEDIDO*\n\n" .
                       "👤 Adultos: {$adultos} x 125 Bs.\n" .
                       "👶 Niños: {$ninos} x 80 Bs.\n" .
                       "💰 *TOTAL A PAGAR: {$totalBs} Bs.*\n\n" .
                       "A continuación te envío el QR para tu pago:";

            $whatsAppService->enviarMensajeBot($phoneFull, $resumen);
            
            usleep(1000000); // 1 segundo de espera real
            $whatsAppService->enviarQR($phoneFull);
            
            return response()->json(['status' => 'flujo_terminado']);
        }

        return response()->json(['status' => 'sin_cambios']);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WhatsAppService;
use App\Models\Brunch;
use App\Models\Setting;
use Illuminate\Support\Facades\DB; // Importante para transacciones

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->all();
        
        // 1. FILTRO DE MENSAJES SALIENTES
        // Si el mensaje viene de "mí mismo" (del bot), lo ignoramos para no entrar en bucle
        if (isset($data['data']['key']['fromMe']) && $data['data']['key']['fromMe'] === true) {
            return response()->json(['status' => 'ignorar_mensaje_propio']);
        }

        $remoteJid = $data['data']['key']['remoteJid'] ?? null;
        if (!$remoteJid) return response()->json(['status' => 'no_jid']);

        // Extraer texto
        $mensajeRaw = $data['data']['message']['conversation'] 
                   ?? $data['data']['message']['extendedTextMessage']['text'] 
                   ?? $data['data']['message']['imageMessage']['caption'] 
                   ?? '';
        
        $mensaje = trim(mb_strtolower($mensajeRaw));
        $esImagen = isset($data['data']['message']['imageMessage']);
        $phoneShort = substr(preg_replace('/\D/', '', $remoteJid), -8); 

        // 2. BLOQUEO DE BASE DE DATOS (Lock For Update)
        // Usamos una transacción para que si llegan dos mensajes, el segundo espere a que el primero termine
        return DB::transaction(function () use ($phoneShort, $mensaje, $esImagen, $remoteJid) {
            
            $brunch = Brunch::where('phone', 'LIKE', "%$phoneShort%")
                            ->orderBy('created_at', 'desc')
                            ->lockForUpdate() // Evita que otro proceso lea esto al mismo tiempo
                            ->first();

            if (!$brunch) return response()->json(['status' => 'no_record']);

            $whatsAppService = new WhatsAppService();
            $estado = $brunch->whatsapp_text; 
            if (is_string($estado)) $estado = json_decode($estado, true);
            $estado = $estado ?: ['paso' => 'inicio'];
            
            $limiteMaximo = (int)$brunch->amount;

            // --- LÓGICA DE PASOS CON CIERRES ESTRICTOS ---

            // PASO 1: ACTIVACIÓN
            if ($mensaje === 'si' && $estado['paso'] === 'inicio') {
                $brunch->whatsapp_text = ['paso' => 'esperando_adultos'];
                $brunch->save();

                $whatsAppService->enviarMensajeBot($remoteJid, "¡Excelente! 👋 Tu reserva es para *{$limiteMaximo} personas*.\n\n¿Cuántos de ellos son *ADULTOS*?\n_(Responde solo el número)_");
                return response()->json(['status' => 'paso_1_completado']);
            }

            // PASO 2: PROCESAR NÚMERO
            if ($estado['paso'] === 'esperando_adultos') {
                // Protección: Si el mensaje sigue siendo "si", es que es un duplicado o el usuario está repitiendo. No hacemos nada.
                if ($mensaje === 'si') return response()->json(['status' => 'esperando_numero_real']);

                $soloNum = preg_replace('/\D/', '', $mensaje);
                if ($soloNum === '') {
                    // Si el usuario escribe texto en lugar de número
                    return response()->json(['status' => 'no_es_numero']);
                }

                $adultos = (int)$soloNum;
                if ($adultos > $limiteMaximo) {
                    $whatsAppService->enviarMensajeBot($remoteJid, "⚠️ No puedes pagar más de {$limiteMaximo} personas. ¿Cuántos adultos son?");
                    return response()->json(['status' => 'error_cantidad']);
                }

                // Cálculos
                $setting = Setting::first();
                $pA = $setting->precio_adulto ?? 125;
                $pN = $setting->precio_nino ?? 80;
                $ninos = $limiteMaximo - $adultos;
                $total = ($adultos * $pA) + ($ninos * $pN);

                $brunch->whatsapp_text = ['paso' => 'esperando_voucher', 'total' => $total];
                $brunch->price = $total;
                $brunch->adults= $adultos;
                $brunch->children = $ninos;
                $brunch->status = 'waiting_payment';
                $brunch->save();

                $whatsAppService->enviarMensajeBot($remoteJid, "✅ *RESUMEN DE TU PEDIDO*\n\n👤 Adultos: {$adultos}\n👶 Niños: {$ninos}\n💰 *TOTAL: {$total} Bs.*");
                sleep(1);
                $whatsAppService->enviarQR($remoteJid);
                
                return response()->json(['status' => 'paso_2_completado']);
            }

            // PASO 3: COMPROBANTE
            if ($estado['paso'] === 'esperando_voucher') {
                if ($esImagen) {
                    $brunch->status = 'paid';
                    
                    $brunch->whatsapp_text = ['paso' => 'finalizado'];
                    $brunch->save();

                    $whatsAppService->enviarMensajeBot($remoteJid, "🙌 *¡Recibido!* Gracias. Validaremos tu pago a la brevedad.");
                    return response()->json(['status' => 'finalizado']);
                }
                // Si mandan texto en lugar de imagen, no respondemos nada para no saturar, o un recordatorio simple
                return response()->json(['status' => 'esperando_imagen']);
            }

            return response()->json(['status' => 'sin_cambios']);
        });
    }
}
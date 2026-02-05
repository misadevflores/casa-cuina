<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $baseUrl;
    protected $apikey;
    protected $instance;

    public function __construct()
    {
        $this->baseUrl = config('services.evolution.url', 'https://evolution-api-production-c8bd.up.railway.app');
        $this->apikey = config('services.evolution.api_key');
        $this->instance = env('EVOLUTION_INSTANCE_NAME', 'misa-bot');
    }

    public function notificarReserva($reserva)
    {
        if (!$this->instance || !$this->apikey) {
            Log::error("WhatsAppService: Falta configuración.");
            return;
        }

        // --- FORMATEAR NÚMERO DEL CLIENTE ---
        $phone = preg_replace('/\D/', '', $reserva->phone_number); // Quita todo lo que no sea número
        
        // Si el número tiene 8 dígitos (típico de celular en Bolivia), le ponemos el 591
        if (strlen($phone) === 8) {
            $phone = '591' . $phone;
        }

        // --- FORMATEAR FECHA ---
        $fechaFormateada = ($reserva->booking_date instanceof \DateTime) 
            ? $reserva->booking_date->format('d/m/Y') 
            : $reserva->booking_date;

        // 1. MENSAJE AL CLIENTE
        $this->enviarTexto(
            $phone,
            "¡Hola {$reserva->customer_name}! 🍽️ Tu reserva en Casa Cuina para la fecha {$fechaFormateada} a las {$reserva->booking_time} ha sido creada con éxito. ¡Te esperamos!"
        );

        // 2. MENSAJE AL ADMINISTRADOR
        $adminPhone = env('ADMIN_WHATSAPP_NUMBER');
        
        if ($adminPhone) {
            // También aseguramos el código de país para el admin por si acaso
            $adminPhone = preg_replace('/\D/', '', $adminPhone);
            if (strlen($adminPhone) === 8) {
                $adminPhone = '591' . $adminPhone;
            }

            $detalleAdmin = "🚨 *NUEVA RESERVA RECIBIDA*\n\n" .
                            "👤 *Cliente:* {$reserva->customer_name}\n" .
                            "📞 *Teléfono:* {$phone}\n" .
                            "📅 *Fecha:* {$fechaFormateada}\n" .
                            "⏰ *Hora:* {$reserva->booking_time}\n" .
                            "👥 *Personas:* {$reserva->guest_count}\n" .
                            "📝 *Notas:* " . ($reserva->notes ?? 'Ninguna');

            $this->enviarTexto($adminPhone, $detalleAdmin);
        }
    }

    private function enviarTexto($numero, $texto)
    {
        try {
            return Http::timeout(10) // 10 seconds timeout
                ->withHeaders(['apikey' => $this->apikey])
                ->post("{$this->baseUrl}/message/sendText/{$this->instance}", [
                    "number" => preg_replace('/[^0-9]/', '', $numero),
                    "text" => $texto,
                    "delay" => 1200
                ]);
        } catch (\Exception $e) {
            Log::error("Error sending WhatsApp message: " . $e->getMessage());
            // Return a failed response or null to indicate failure
            return null;
        }
    }
}

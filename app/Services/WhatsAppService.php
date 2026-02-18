<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Setting;
use App\Models\WhatsAppInstance;

class WhatsAppService
{
    protected $baseUrl;
    protected $apikey;
    protected $instance;

    public function __construct()
    {
        $this->baseUrl = config('services.evolution.url', 'https://evolution-api-production-c8bd.up.railway.app');
        $this->apikey = config('services.evolution.api_key');

        // Get instance from database instead of .env
        $instance = WhatsAppInstance::first();
        $this->instance = $instance ? $instance->name : env('EVOLUTION_INSTANCE_NAME', 'misa-bot');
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
        $this->enviarMensajeBot(
            $phone,
            "¡Hola *{$reserva->customer_name}*! 🍽️ Tu reserva en Casa Cuina para la fecha *{$fechaFormateada}* a las *{$reserva->booking_time}* ha sido creada con éxito. ¡Te esperamos!"
        );

        // 2. MENSAJE AL ADMINISTRADOR
        $setting = Setting::first();
        $adminPhone = $setting ? $setting->whatsapp_notify : env('ADMIN_WHATSAPP_NUMBER');

        if ($adminPhone) {
            // También aseguramos el código de país para el admin por si acaso
            $adminPhone = preg_replace('/\D/', '', $adminPhone);
            if (strlen($adminPhone) === 8) {
                $adminPhone = '591' . $adminPhone;
            }

            $detalleAdmin = "🚨 *NUEVA RESERVA RECIBIDA*\n\n" .
                            "👤 *RESERVA:* {$reserva->codigo}\n" .
                            "👤 *Cliente:* {$reserva->customer_name}\n" .
                            "📞 *Teléfono:* {$phone}\n" .
                            "📅 *Fecha:* {$fechaFormateada}\n" .
                            "⏰ *Hora:* {$reserva->booking_time}\n" .
                            "👥 *Personas:* {$reserva->guest_count}\n" .
                            "📝 *Notas:* " . ($reserva->notes ?? 'Ninguna');

            $this->enviarMensajeBot($adminPhone, $detalleAdmin);
        }
    }

    public function notificarEvento($evento)
    {
        Log::info("WhatsAppService: instance={$this->instance}, apikey=" . ($this->apikey ? 'set' : 'not set') . ", baseUrl={$this->baseUrl}");
        if (!$this->instance || !$this->apikey) {
            Log::error("WhatsAppService: Falta configuración. Instance: {$this->instance}, API Key: " . ($this->apikey ? 'set' : 'not set'));
            return false;
        }

        // --- FORMATEAR NÚMERO DEL CLIENTE ---
        $phone = preg_replace('/\D/', '', $evento->phone); // Quita todo lo que no sea número

        // Si el número tiene 8 dígitos (típico de celular en Bolivia), le ponemos el 591
        if (strlen($phone) === 8) {
            $phone = '591' . $phone;
        }

        // --- FORMATEAR FECHA ---
        $fechaFormateada = ($evento->date instanceof \DateTime)
            ? $evento->date->format('d/m/Y')
            : $evento->date;

        // --- FORMATEAR CHECK_LIST ---
        $checkListText = '';
        if ($evento->check_list && is_array($evento->check_list)) {
            $checkListText = "\n📋 *Lista de equipos o raider:*\n";
            foreach ($evento->check_list as $item => $quantity) {
                $checkListText .= "  - {$item}: {$quantity}\n";
            }
        }

        $success = true;

        // 1. MENSAJE AL CLIENTE
        $responseCliente = $this->enviarMensajeBot(
            $phone,
            "¡Hola {$evento->name}! Gracias por enviar tu cotización para el evento *{$evento->event}*. Hemos recibido toda la información y te contactaremos pronto para confirmar los detalles."
        );
        if (!$responseCliente || !$responseCliente->successful()) {
            $success = false;
            Log::error("Error enviando WhatsApp al cliente: " . ($responseCliente ? $responseCliente->body() : 'No response'));
        }

        // 2. MENSAJE AL ADMINISTRADOR
        $setting = Setting::first();
        $adminPhone = $setting ? $setting->whatsapp_notify : env('ADMIN_WHATSAPP_NUMBER');

        if ($adminPhone) {
            // También aseguramos el código de país para el admin por si acaso
            $adminPhone = preg_replace('/\D/', '', $adminPhone);
            if (strlen($adminPhone) === 8) {
                $adminPhone = '591' . $adminPhone;
            }

            $detalleAdmin = "🚨 *NUEVO EVENTO RECIBIDO*\n\n👤 *Cliente:* {$evento->name}\n📞 *Teléfono:* {$phone}\n🎉 *Evento:* {$evento->event}\n📅 *Fecha:* {$fechaFormateada}\n⏰ *Hora Inicio:* {$evento->start_time}\n⏰ *Hora Fin:* {$evento->end_time}\n👥 *Cantidad Invitados:* {$evento->amount_guests}\n" . $checkListText;


            $responseAdmin = $this->enviarMensajeBot($adminPhone, $detalleAdmin);
            if (!$responseAdmin || !$responseAdmin->successful()) {
                $success = false;
                Log::error("Error enviando WhatsApp al administrador: " . ($responseAdmin ? $responseAdmin->body() : 'No response'));
            }
        }

        return $success;
    }

    public function notificarBrunch($brunch)
    {
        // 1. Validar configuración
        if (!$this->instance || !$this->apikey) {
            Log::error("WhatsAppService: Falta configuración.");
            return false;
        }

        // 2. Inicializar estado en la base de datos (Columna 'note')
        $brunch->update([
            'note' => json_encode(['paso' => 'inicio'])
        ]);

        // 3. Preparar datos del cliente
        $phone = preg_replace('/\D/', '', $brunch->phone);
        if (strlen($phone) === 8) { $phone = '591' . $phone; }

        $fechaFormateada = ($brunch->date_branch instanceof \DateTime)
            ? $brunch->date_branch->format('d/m/Y')
            : ($brunch->date_branch ?? 'No definida');

        // 4. Enviar mensajes al CLIENTE
        $mensajeBienvenida = "¡Hola *{$brunch->name}*! 👋\n\n" .
                            "Confirmamos tu solicitud para el brunch: *{$brunch->type}*.\n" .
                            "📅 *Fecha:* {$fechaFormateada}\n" .
                            "👥 *Reserva para:* {$brunch->amount} personas.\n\n" .
                            "Hemos recibido tus datos correctamente.";
        
        $this->enviarMensajeBot($phone, $mensajeBienvenida);

        $textoPago = "🎫 *¡EVITA FILAS PAGANDO POR ADELANTADO!*\n\n" .
                    "Puedes comprar tus manillas ahora mismo:\n" .
                    "• Adultos: 125 Bs.\n" .
                    "• Menores (2-10 años): 80 Bs.\n\n" .
                    "👉 *¿Deseas comprar tus manillas ahora?*\n" .
                    "Responde con la palabra *SI* para iniciar el pedido.";

        $responseCliente = $this->enviarMensajeBot($phone, $textoPago);

        // 5. NOTIFICACIÓN AL ADMINISTRADOR
        $setting = \App\Models\Setting::first();
        $adminPhone = $setting ? $setting->whatsapp_notify : env('ADMIN_WHATSAPP_NUMBER');

        if ($adminPhone) {
            $adminPhoneClean = preg_replace('/\D/', '', $adminPhone);
            if (strlen($adminPhoneClean) === 8) { $adminPhoneClean = '591' . $adminPhoneClean; }
            
            $detalleAdmin = "🚨 *NUEVO BRUNCH RECIBIDO*\n\n" .
                            "👤 *Cliente:* {$brunch->name}\n" .
                            "📞 *Teléfono:* {$phone}\n" .
                            "🍽️ *Tipo:* {$brunch->type}\n" .
                            "📅 *Fecha:* {$fechaFormateada}\n" .
                            "⏰ *Hora:* {$brunch->time_branch}\n" .
                            "👥 *Personas:* {$brunch->amount}\n" .
                            "📝 *Notas:* " . ($brunch->notes ?? 'Ninguna');
                           
            
            // Usamos enviarMensajeBot que es el nombre correcto de tu función
            $this->enviarMensajeBot($adminPhoneClean, $detalleAdmin);
        }

        // Retornamos el éxito de la operación con el cliente
        return $responseCliente && $responseCliente->successful();
    }
    
   public function enviarMensajeBot($numero, $texto)
    {
        try {
            return Http::timeout(20)
                ->withHeaders(['apikey' => $this->apikey])
                ->post("{$this->baseUrl}/message/sendText/{$this->instance}", [
                    "number" => preg_replace('/[^0-9]/', '', $numero),
                    "text" => $texto,
                    "delay" => 1200
                ]);
        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp: " . $e->getMessage());
            return null;
        }
    }

    public function enviarQR($numero)
    {
        $numero = preg_replace('/\D/', '', $numero); 
        $urlQR = "https://restaurant-reservations.misadevflores.com/images/qr.png"; 

        try {
            return Http::withHeaders(['apikey' => $this->apikey])
                ->post("{$this->baseUrl}/message/sendMedia/{$this->instance}", [
                    "number" => $numero,
                    "mediatype" => "image",
                    "media" => $urlQR,
                    "caption" => "🙌 *¡Excelente decisión!*\n\nEscanea este QR para realizar el pago. Una vez realizado, por favor *envíanos el comprobante por aquí*.",
                    "delay" => 1200
                ]);
        } catch (\Exception $e) {
            Log::error("Error enviando QR: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Reemplaza los marcadores en el texto con los valores proporcionados
     * 
     * @param string $texto Texto con marcadores {campo}
     * @param array $datos Array asociativo con los valores a reemplazar
     * @return string Texto con los marcadores reemplazados
     */
    protected function reemplazarMarcadores($texto, $datos)
    {
        if (empty($texto) || empty($datos)) {
            return $texto;
        }

        foreach ($datos as $clave => $valor) {
            $marcador = '{' . $clave . '}';
            $texto = str_replace($marcador, $valor ?? '', $texto);
        }

        return $texto;
    }
}

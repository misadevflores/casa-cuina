<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Setting;
use App\Models\Brunch;
use App\Models\Booking;
use App\Models\Events;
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

        // --- FORMATEAR HORA A 24 HORAS ---
        $horaFormateada = $this->formatearHora24($reserva->booking_time);

        // Obtener configuración
        $setting = Setting::first();

        // 1. MENSAJE AL CLIENTE (usando mensaje personalizable)
        $mensajeCliente = $setting && $setting->message_reserva_cliente 
            ? $this->reemplazarMarcadores($setting->message_reserva_cliente, [
                'nombre' => $reserva->customer_name,
                'fecha' => $fechaFormateada,
                'hora' => $horaFormateada,
                'codigo' => $reserva->codigo ?? '',
                'personas' => $reserva->guest_count ?? '',
                'notas' => $reserva->notes ?? ''
            ])
            : "¡Hola *{$reserva->customer_name}*! 🍽️ Tu reserva en Casa Cuina para la fecha *{$fechaFormateada}* a las *{$horaFormateada}* ha sido creada con éxito. ¡Te esperamos!";

        $this->enviarMensajeBot($phone, $mensajeCliente);

        // 2. MENSAJE AL ADMINISTRADOR
        $detalleAdmin = '';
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
                            "⏰ *Hora:* {$horaFormateada}\n" .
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

        // --- FORMATEAR HORAS A 24 HORAS ---
        $horaInicioFormateada = $this->formatearHora24($evento->start_time);
        $horaFinFormateada = $this->formatearHora24($evento->end_time);

        // --- FORMATEAR CHECK_LIST ---
        $checkListText = '';
        if ($evento->check_list && is_array($evento->check_list)) {
            $checkListText = "\n📋 *Lista de equipos o raider:*\n";
            foreach ($evento->check_list as $item => $quantity) {
                $checkListText .= "  - {$item}: {$quantity}\n";
            }
        }

        $success = true;

        // Obtener configuración
        $setting = Setting::first();

        // 1. MENSAJE AL CLIENTE (usando mensaje personalizable)
        $mensajeCliente = $setting && $setting->message_evento_cliente 
            ? $this->reemplazarMarcadores($setting->message_evento_cliente, [
                'nombre' => $evento->name,
                'evento' => $evento->event,
                'fecha' => $fechaFormateada,
                'hora_inicio' => $horaInicioFormateada,
                'hora_fin' => $horaFinFormateada,
                'invitados' => $evento->amount_guests ?? ''
            ])
            : "¡Hola {$evento->name}! Gracias por enviar tu cotización para el evento *{$evento->event}*. Hemos recibido toda la información y te contactaremos pronto para confirmar los detalles.";

        $responseCliente = $this->enviarMensajeBot($phone, $mensajeCliente);
        if (!$responseCliente || !$responseCliente->successful()) {
            $success = false;
            Log::error("Error enviando WhatsApp al cliente: " . ($responseCliente ? $responseCliente->body() : 'No response'));
        }

        // 2. MENSAJE AL ADMINISTRADOR
        $detalleAdmin = '';
        $adminPhone = $setting ? $setting->whatsapp_notify : env('ADMIN_WHATSAPP_NUMBER');

        if ($adminPhone) {
            // También aseguramos el código de país para el admin por si acaso
            $adminPhone = preg_replace('/\D/', '', $adminPhone);
            if (strlen($adminPhone) === 8) {
                $adminPhone = '591' . $adminPhone;
            }

            $detalleAdmin = "🚨 *NUEVO EVENTO RECIBIDO*\n\n👤 *Cliente:* {$evento->name}\n📞 *Teléfono:* {$phone}\n🎉 *Evento:* {$evento->event}\n📅 *Fecha:* {$fechaFormateada}\n⏰ *Hora Inicio:* {$horaInicioFormateada}\n⏰ *Hora Fin:* {$horaFinFormateada}\n👥 *Cantidad Invitados:* {$evento->amount_guests}\n" . $checkListText;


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
            'whatsapp_text' => json_encode(['paso' => 'inicio'])
        ]);
        
        // Obtener configuración
        $setting = Setting::first();
        $adminPhone = $setting ? $setting->whatsapp_notify : env('ADMIN_WHATSAPP_NUMBER');
        $setting_adultos = $setting ? $setting->precio_adulto : 125;
        $setting_ninos = $setting ? $setting->precio_nino : 80;

        
        // 3. Preparar datos del cliente
        $phone = preg_replace('/\D/', '', $brunch->phone);
        if (strlen($phone) === 8) { $phone = '591' . $phone; }

        $fechaFormateada = ($brunch->date_branch instanceof \DateTime)
            ? $brunch->date_branch->format('d/m/Y')
            : ($brunch->date_branch ?? 'No definida');

        // --- FORMATEAR HORAS A 24 HORAS ---
        $horaInicioFormateada = $this->formatearHora24($brunch->start_time);
        $horaFinFormateada = $this->formatearHora24($brunch->end_time);

        // Calcular total a pagar
        $totalPagar = ($brunch->adults * $setting_adultos) + ($brunch->children * $setting_ninos);
        $tipoBrunch = $brunch->type ?? $brunch->service_type ?? 'Brunch';

        // 4. Enviar mensajes al CLIENTE (usando mensaje personalizable)
        $mensajeBienvenida = $setting && $setting->message_brunch_cliente 
            ? $this->reemplazarMarcadores($setting->message_brunch_cliente, [
                'nombre' => $brunch->name,
                'tipo' => $tipoBrunch,
                'fecha' => $fechaFormateada,
                'hora' => $horaInicioFormateada,
                'hora_fin' => $horaFinFormateada,
                'personas' => $brunch->amount ?? '',
                'adultos' => $brunch->adults ?? '',
                'ninos' => $brunch->children ?? '',
                'total_pagar' => $totalPagar
            ])
            : "¡Hola *{$brunch->name}*! 👋\n\n" .
              "Confirmamos tu solicitud para el: *{$tipoBrunch}*.\n" .
              "📅 *Fecha:* {$fechaFormateada}\n" .
              "👥 *Reserva para:* {$brunch->amount} personas.\n\n" .
              "Hemos recibido tus datos correctamente.";
        
        $this->enviarMensajeBot($phone, $mensajeBienvenida);

        $textoPago = '';
        $textoPago = "🎫 *¡EVITA FILAS PAGANDO POR ADELANTADO!*\n\n" .
                    "Puedes comprar tus manillas ahora mismo:\n" .
                    "• Adultos: {$setting_adultos} Bs.\n" .
                    "• Menores (2-10 años): {$setting_ninos} Bs.\n\n" .
                    "👉 *¿Deseas comprar tus manillas ahora?*\n" .
                    "Responde con la palabra *SI* para iniciar el pedido.";

        $responseCliente = $this->enviarMensajeBot($phone, $textoPago);

        $detalleAdmin = '';

        if ($adminPhone) {
            $adminPhoneClean = preg_replace('/\D/', '', $adminPhone);
            if (strlen($adminPhoneClean) === 8) { $adminPhoneClean = '591' . $adminPhoneClean; }
            
            $detalleAdmin = "🚨 *NUEVO BRUNCH RECIBIDO*\n\n" .
                            "👤 *Cliente:* {$brunch->name}\n" .
                            "📞 *Teléfono:* {$phone}\n" .
                            "🍽️ *Tipo:* {$tipoBrunch}\n" .
                            "📅 *Fecha:* {$fechaFormateada}\n" .
                            "⏰ *Hora inicio:* {$horaInicioFormateada}\n" .
                            "⏰ *Hora final:* {$horaFinFormateada}\n" .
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

    /**
     * Formatea la hora a formato 24 horas (solo hora y minuto)
     * 
     * @param string|\DateTime $hora La hora a formatear
     * @return string Hora formateada en formato 24 horas (ej: 14:30)
     */
    protected function formatearHora24($hora)
    {
        if (empty($hora)) {
            return '';
        }

        try {
            // Si es un objeto DateTime, lo convertimos directamente
            if ($hora instanceof \DateTime) {
                return $hora->format('H:i');
            }

            // Si es una cadena, intentamos parsearla
            $dateTime = \DateTime::createFromFormat('H:i:s', $hora);
            if ($dateTime === false) {
                $dateTime = \DateTime::createFromFormat('H:i', $hora);
            }
            if ($dateTime === false) {
                return $hora; // Devolvemos original si no podemos parsear
            }
            
            return $dateTime->format('H:i');
        } catch (\Exception $e) {
            return $hora;
        }
    }

    /**
     * Formatea la fecha en español (ej: Lunes, 02 de noviembre, 2026)
     * 
     * @param string|\DateTime $fecha La fecha a formatear
     * @return string Fecha formateada en español
     */
    protected function formatearFechaEs($fecha)
    {
        if (empty($fecha)) {
            return '';
        }

        try {
            // Convertir a DateTime si es necesario
            $dateTime = $fecha instanceof \DateTime ? $fecha : new \DateTime($fecha);
            
            // Arrays con los nombres en español
            $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
            $meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            
            $diaSemana = $dias[$dateTime->format('w')];
            $diaMes = $dateTime->format('d');
            $mes = $meses[$dateTime->format('n')];
            $anio = $dateTime->format('Y');
            
            return sprintf('%s, %s de %s, %s', $diaSemana, $diaMes, $mes, $anio);
        } catch (\Exception $e) {
            return $fecha;
        }
    }

    public function enviarResumenDiarioAdmin()
    {
        if (!$this->instance || !$this->apikey) return;

        $hoy = date('Y-m-d');
        $setting = Setting::first();
        $adminPhone = $setting ? $setting->whatsapp_notify : env('ADMIN_WHATSAPP_NUMBER');

        if (!$adminPhone) return;

        // 1. Carga de datos (Ajusta los nombres de modelos si varían)
        $brunches = Brunch::whereDate('date_branch', $hoy)->get();
        $reservas = Booking::whereDate('booking_date', $hoy)->get(); 
        $eventos  = Events::whereDate('date', $hoy)->get();

        // Si no hay nada en ninguna tabla, no molestamos al admin
        if ($brunches->isEmpty() && $reservas->isEmpty() && $eventos->isEmpty()) return;

        // 2. Construcción del Mensaje Único
        $mensaje = "📋 *REPORTE MAESTRO - " . date('d/m/Y') . "*\n";
        $mensaje .= "__________________________\n\n";

        $totalPersonas = 0;

        // --- SECCIÓN BRUNCHES ---
        if ($brunches->isNotEmpty()) {
            $mensaje .= "🍳 *BRUNCHES:* (" . $brunches->count() . ")\n";
            foreach ($brunches as $b) {
                $status = ($b->status === 'confirmed') ? '✅' : '⏳';
                $mensaje .= "• {$status} {$b->name} | {$b->amount}p | {$this->formatearHora24($b->start_time)}\n";
                $totalPersonas += $b->amount;
            }
            $mensaje .= "\n";
        }

        // --- SECCIÓN RESERVAS ---
        if ($reservas->isNotEmpty()) {
            $mensaje .= "🍽️ *RESERVAS DE MESA:* (" . $reservas->count() . ")\n";
            foreach ($reservas as $r) {
                $mensaje .= "• 📍 {$r->customer_name} | {$r->guest_count}p | {$this->formatearHora24($r->booking_time)}\n";
                $totalPersonas += $r->guest_count;
            }
            $mensaje .= "\n";
        }

        // --- SECCIÓN EVENTOS ---
        if ($eventos->isNotEmpty()) {
            $mensaje .= "🎉 *EVENTOS:* (" . $eventos->count() . ")\n";
            foreach ($eventos as $e) {
                $mensaje .= "• ✨ {$e->event} | {$e->name} | " . $this->formatearHora24($e->start_time) . "\n";
                // Si los eventos tienen cantidad de invitados, súmalos aquí también
                if(isset($e->amount_guests)) $totalPersonas += $e->amount_guests;
            }
            $mensaje .= "\n";
        }

        // --- TOTALES ---
        $mensaje .= "__________________________\n";
        $mensaje .= "👥 *TOTAL COMENSALES HOY:* {$totalPersonas}\n\n";
        $mensaje .= "🚀 _¡Buen servicio, equipo!_";

        // 3. Envío
        $adminPhone = preg_replace('/\D/', '', $adminPhone);
        if (strlen($adminPhone) === 8) $adminPhone = '591' . $adminPhone;

        return $this->enviarMensajeBot($adminPhone, $mensaje);
    }
}

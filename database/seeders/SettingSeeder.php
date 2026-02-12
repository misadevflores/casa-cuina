<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1], // Since it's a single row table
            [
                // Información básica del negocio
                'name' => 'Casa Cuina',
                'phone' => '+591 2222222',
                'email' => 'reservas@casacuina.com.bo',
                'address' => 'Calle Comercio 1234, Zona Sopocachi, La Paz, Bolivia',

                // Horarios
                'start_time' => '07:00:00',
                'end_time' => '23:00:00',
                'days_open' => 'Lunes a Domingo',

                // WhatsApp
                'whatsapp_number' => '+591 77777777',
                'whatsapp_enabled' => true,
                'whatsapp_message' => '¡Bienvenido a Casa Cuina! ¿En qué podemos ayudarte hoy?',

                // Imágenes y branding (placeholders)
                'logo' => null,
                'favicon' => null,
                'background_form' => null,

                // Redes sociales
                'facebook_url' => 'https://www.facebook.com/casacuinabolivia',
                'instagram_url' => 'https://www.instagram.com/casa_cuina',
                'twitter_url' => 'https://twitter.com/casa_cuina',

                // Google Maps
                'google_maps_api_key' => null,
                'latitude' => -16.5097,
                'longitude' => -68.1222,

                // Impuestos
                'tax_percentage' => 13.00, // IVA Bolivia

                // WhatsApp Services (placeholders - usuario debe configurar)
                'qr_code' => null,
                'qr_expiration_date' => null,
                'api_url' => null,
                'api_token' => null,
                'instance_name' => 'casa_cuina',

                // Mensajes personalizables
                'message_reserva_cliente' => '¡Hola {nombre}! Tu reserva para el {fecha} a las {hora} ha sido confirmada. ¡Te esperamos!',
                'message_evento_cliente' => '¡Hola {nombre}! Gracias por tu interés en nuestros servicios para {evento}. Nos contactaremos pronto para coordinar los detalles.',
                'message_brunch_cliente' => '¡Hola {nombre}! Tu entrada para brunch es {tipo}. El total a pagar es {total_pagar} Bs. ¡Que disfrutes tu comida!',

                // Precios de manillas
                'precio_adulto' => 125.00,
                'precio_nino' => 80.00,
            ]
        );
    }
}

<?php

namespace App\Observers;

use App\Models\Booking;
use WallaceMartinss\FilamentEvolution\Services\EvolutionClient;
use Illuminate\Support\Facades\Log;

class BookingObserver
{
    protected EvolutionClient $evolutionClient;

    public function __construct(EvolutionClient $evolutionClient)
    {
        $this->evolutionClient = $evolutionClient;
    }

    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        try {
            // Get the default instance from config
            $instanceName = config('filament-evolution.default_instance');

            if (!$instanceName) {
                Log::warning('No default WhatsApp instance configured for booking notifications');
                return;
            }

            // Format phone number (remove all non-digits and add country code if needed)
            $phoneNumber = $this->formatPhoneNumber($booking->phone_number);

            // Create the message
            $message = $this->buildBookingMessage($booking);

            // Send the message
            $response = $this->evolutionClient->sendText(
                instanceName: $instanceName,
                number: $phoneNumber,
                text: $message
            );

            Log::info('WhatsApp booking confirmation sent', [
                'booking_id' => $booking->id,
                'phone' => $phoneNumber,
                'response' => $response
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp booking confirmation', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Format phone number for WhatsApp
     */
    protected function formatPhoneNumber(string $phone): string
    {
        // Remove all non-digits
        $cleaned = preg_replace('/\D/', '', $phone);

        // Add country code if not present (assuming Spain +34)
        if (strlen($cleaned) === 9) {
            $cleaned = '34' . $cleaned;
        }

        return $cleaned;
    }

    /**
     * Build the booking confirmation message
     */
    protected function buildBookingMessage(Booking $booking): string
    {
        $message = "🍽️ *Confirmación de Reserva - Casa Cuina*\n\n";
        $message .= "Hola {$booking->customer_name}!\n\n";
        $message .= "Tu reserva ha sido confirmada:\n";
        $message .= "📅 Fecha: " . $booking->booking_date->format('d/m/Y') . "\n";
        $message .= "⏰ Hora: {$booking->booking_time}\n";
        $message .= "👥 Número de personas: {$booking->guest_count}\n";

        if ($booking->notes) {
            $message .= "📝 Notas: {$booking->notes}\n";
        }

        $message .= "\n¡Te esperamos en Casa Cuina!\n";
        $message .= "Si necesitas modificar tu reserva, contáctanos.";

        return $message;
    }
}

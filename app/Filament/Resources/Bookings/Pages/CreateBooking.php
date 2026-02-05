<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Services\WhatsAppService; // Importamos el servicio
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;

    /**
     * Este método se ejecuta automáticamente después de guardar
     * la reserva en la base de datos.
     */
    protected function afterCreate(): void
    {
        // $this->record contiene el objeto de la reserva recién creada
        $reserva = $this->record; 
        
        // Ejecuta el envío doble (al cliente y al administrador)
        // Usamos app() para resolver el servicio de forma limpia
        app(WhatsAppService::class)->notificarReserva($reserva);
    }
}
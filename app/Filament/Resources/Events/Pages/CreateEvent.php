<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use App\Services\WhatsAppService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateEvent extends CreateRecord
{
    protected static string $resource = EventResource::class;

    protected function afterCreate(): void
    {
        $event = $this->record;

        try {
            app(WhatsAppService::class)->notificarEvento($event);
            Log::info('WhatsApp notification sent for new event from Filament', [
                'event_id' => $event->id,
                'name' => $event->name,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification for event from Filament', [
                'event_id' => $event->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}

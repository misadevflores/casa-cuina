<?php

namespace App\Filament\Resources\Brunches\Pages;

use App\Filament\Resources\Brunches\BrunchResource;
use App\Services\WhatsAppService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateBrunch extends CreateRecord
{
    protected static string $resource = BrunchResource::class;

    protected function afterCreate(): void
    {
        $brunch = $this->record;

        try {
            app(WhatsAppService::class)->notificarBrunch($brunch);
            Log::info('WhatsApp notification sent for new brunch from Filament', [
                'brunch_id' => $brunch->id,
                'name' => $brunch->name,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification for brunch from Filament', [
                'brunch_id' => $brunch->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}

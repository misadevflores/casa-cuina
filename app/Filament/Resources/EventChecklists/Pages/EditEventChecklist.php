<?php

namespace App\Filament\Resources\EventChecklists\Pages;

use App\Filament\Resources\EventChecklists\EventChecklistResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEventChecklist extends EditRecord
{
    protected static string $resource = EventChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

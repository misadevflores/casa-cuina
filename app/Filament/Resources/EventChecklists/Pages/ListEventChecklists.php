<?php

namespace App\Filament\Resources\EventChecklists\Pages;

use App\Filament\Resources\EventChecklists\EventChecklistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventChecklists extends ListRecords
{
    protected static string $resource = EventChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

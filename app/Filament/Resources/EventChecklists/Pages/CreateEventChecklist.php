<?php

namespace App\Filament\Resources\EventChecklists\Pages;

use App\Filament\Resources\EventChecklists\EventChecklistResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEventChecklist extends CreateRecord
{
    protected static string $resource = EventChecklistResource::class;
}

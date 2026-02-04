<?php

namespace App\Filament\Resources\BuffetServices\Pages;

use App\Filament\Resources\BuffetServices\BuffetServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBuffetService extends EditRecord
{
    protected static string $resource = BuffetServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

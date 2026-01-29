<?php

namespace App\Filament\Resources\CustomLinks\Pages;

use App\Filament\Resources\CustomLinks\CustomLinkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomLink extends EditRecord
{
    protected static string $resource = CustomLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

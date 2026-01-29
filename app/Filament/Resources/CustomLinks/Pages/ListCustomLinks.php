<?php

namespace App\Filament\Resources\CustomLinks\Pages;

use App\Filament\Resources\CustomLinks\CustomLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomLinks extends ListRecords
{
    protected static string $resource = CustomLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\BuffetServices\Pages;

use App\Filament\Resources\BuffetServices\BuffetServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBuffetServices extends ListRecords
{
    protected static string $resource = BuffetServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

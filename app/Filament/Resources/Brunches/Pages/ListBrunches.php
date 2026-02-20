<?php

namespace App\Filament\Resources\Brunches\Pages;

use App\Filament\Resources\Brunches\BrunchResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBrunches extends ListRecords
{
    protected static string $resource = BrunchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modal(),
        ];
    }
}

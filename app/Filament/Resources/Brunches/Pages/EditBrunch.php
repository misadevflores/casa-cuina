<?php

namespace App\Filament\Resources\Brunches\Pages;

use App\Filament\Resources\Brunches\BrunchResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBrunch extends EditRecord
{
    protected static string $resource = BrunchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

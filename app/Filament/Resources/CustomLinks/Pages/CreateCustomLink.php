<?php

namespace App\Filament\Resources\CustomLinks\Pages;

use App\Filament\Resources\CustomLinks\CustomLinkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomLink extends CreateRecord
{
    protected static string $resource = CustomLinkResource::class;
}

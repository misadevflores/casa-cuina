<?php

namespace App\Filament\Resources\BuffetServices\Schemas;

use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;

class BuffetServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')->required(),
            ]);
    }
}

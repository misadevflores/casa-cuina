<?php

namespace App\Filament\Resources\EventServices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')->required(),
            ]);
    }
}

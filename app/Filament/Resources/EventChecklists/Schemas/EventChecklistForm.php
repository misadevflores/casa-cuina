<?php

namespace App\Filament\Resources\EventChecklists\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;

class EventChecklistForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('name')->required(),
                TextInput::make('cantidad')->numeric(),
                Textarea::make('service_description')->columnSpanFull(),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('$'), // Añade el símbolo de moneda
            ]);
    }
}


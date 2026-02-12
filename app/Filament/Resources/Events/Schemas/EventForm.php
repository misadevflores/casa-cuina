<?php

namespace App\Filament\Resources\Events\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->required()
                    ->maxLength(50),
                TextInput::make('amount')
                    ->label('Monto')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('event')
                    ->label('Evento')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('date')
                    ->label('Fecha')
                    ->required()
                    ->minDate(Carbon::today()),
                Textarea::make('check_list')
                    ->label('Lista de verificación')
                    ->nullable()
                    ->rows(4),
                TextInput::make('amount_guests')
                    ->label('Cantidad de invitados')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                TimePicker::make('start_time')
                    ->label('Hora de inicio')
                    ->required()
                    ->minutesStep(30),
                TimePicker::make('end_time')
                    ->label('Hora de fin')
                    ->required()
                    ->minutesStep(30),
            ]);
    }
}

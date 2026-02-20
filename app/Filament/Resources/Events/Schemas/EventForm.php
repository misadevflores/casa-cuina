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
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->nullable()
                    ->numeric()
                    ->maxLength(20),
                TextInput::make('amount')
                    ->label('Monto')
                    ->nullable()
                    ->numeric(),
                TextInput::make('event')
                    ->label('Evento')
                    ->nullable()
                    ->maxLength(255),
                DatePicker::make('date')
                    ->label('Fecha')
                    ->nullable()
                    ->minDate(Carbon::today()),
                Textarea::make('check_list')
                    ->label('Lista de verificación')
                    ->nullable()
                    ->rows(4),
                TextInput::make('amount_guests')
                    ->label('Cantidad de invitados')
                    ->nullable()
                    ->numeric(),
                TimePicker::make('start_time')
                    ->label('Hora de inicio')
                    ->nullable()
                    ->minutesStep(30),
                TimePicker::make('end_time')
                    ->label('Hora de fin')
                    ->nullable()
                    ->minutesStep(30),
                TextInput::make('note')
                    ->label('Notas')
                    ->nullable()
                    ->maxLength(225),
            ]);
    }
}

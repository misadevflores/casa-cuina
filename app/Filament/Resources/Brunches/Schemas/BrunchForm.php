<?php

namespace App\Filament\Resources\Brunches\Schemas;

use App\Models\BuffetService;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BrunchForm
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
                Select::make('type')
                    ->label('Tipo')
                    ->options(BuffetService::pluck('type', 'type')->toArray())
                    ->required(),
                DatePicker::make('date_branch')
                    ->label('Fecha')
                    ->required()
                    ->minDate(Carbon::today()),
                TimePicker::make('time_branch')
                    ->label('Hora')
                    ->required()
                    ->minutesStep(30),
                TextInput::make('price')
                    ->label('Precio')
                    ->required()
                    ->numeric()
                    ->minValue(0),
            ]);
    }
}

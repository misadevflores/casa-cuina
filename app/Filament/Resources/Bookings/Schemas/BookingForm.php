<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('codigo')
                    ->label('Código')
                    ->required()
                    ->maxLength(5)
                    ->unique(ignoreRecord: true),
                TextInput::make('guest_count')
                    ->label('Número de personas')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                DatePicker::make('booking_date')
                    ->label('Fecha de reserva')
                    ->required()
                    ->minDate(Carbon::today()),
                TimePicker::make('booking_time')
                    ->label('Hora de reserva')
                    ->required()
                    ->minutesStep(30)
                    ->afterStateUpdated(function ($state, $set, $get) {
                        $bookingDate = $get('booking_date');
                        if ($bookingDate && Carbon::parse($bookingDate)->isToday()) {
                            $minTime = Carbon::now()->addMinutes(30)->format('H:i');
                            if ($state < $minTime) {
                                $set('booking_time', $minTime);
                            }
                        }
                    }),
                TextInput::make('customer_name')
                    ->label('Nombre del cliente')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone_number')
                    ->label('Número de teléfono')
                    ->required()
                    ->maxLength(50),
                Textarea::make('notes')
                    ->label('Notas')
                    ->nullable()
                    ->maxLength(255),
                Select::make('status')
                    ->label('Estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'confirmado' => 'Confirmado',
                        'cancelado' => 'Cancelado',
                    ])
                    ->default('pendiente')
                    ->required(),
                \Filament\Forms\Components\Toggle::make('in_person')
                    ->label('En persona')
                    ->default(true),
            ]);
    }
}

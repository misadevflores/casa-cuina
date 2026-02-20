<?php

namespace App\Filament\Resources\Brunches\Schemas;

use App\Models\BuffetService;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                    ->maxLength(20),
                TextInput::make('amount')
                    ->label('Cantidad de Personas')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                Select::make('service_type')
                    ->label('Tipo de Servicio')
                    ->options(BuffetService::pluck('type', 'type')->toArray())
                    ->required(),
                DatePicker::make('date_branch')
                    ->label('Fecha')
                    ->required()
                    ->minDate(Carbon::today()),
                TimePicker::make('start_time')
                    ->label('Hora de Inicio')
                    ->nullable()
                    ->minutesStep(30),
                TimePicker::make('end_time')
                    ->label('Hora de Fin')
                    ->nullable()
                    ->minutesStep(30),
                TextInput::make('price')
                    ->label('Precio')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('€'),
                FileUpload::make('voucher_path')
                    ->label('Comprobante de Pago')
                    ->nullable()
                    ->directory('vouchers')
                    ->acceptedFileTypes(['image/*', 'application/pdf']),
                Select::make('status')
                    ->label('Estado')
                    ->options([
                        'pending' => 'Pendiente',
                        'waiting_payment' => 'Esperando Pago',
                        'paid' => 'Pagado',
                        'confirmed' => 'Confirmado',
                    ])
                    ->default('pending')
                    ->required(),
                Textarea::make('note')
                    ->label('Notas')
                    ->nullable()
                    ->maxLength(1000)
                    ->rows(3),
            ]);
    }
}

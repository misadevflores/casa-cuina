<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
             
                       
                TextInput::make('name')
                                    ->label('Nombre')
                                    ->placeholder('Ingrese el nombre')
                                    ->maxLength(20)
                                    ->nullable(),
                                TextInput::make('phone')
                                    ->label('Teléfono')
                                    ->placeholder('Ingrese el número de teléfono')
                                    ->numeric()
                                    ->nullable(),
                                TimePicker::make('start_time')
                                    ->label('Hora de Inicio')
                                    ->placeholder('Seleccione la hora de inicio')
                                    ->nullable(),
                                TimePicker::make('end_time')
                                    ->label('Hora de Fin')
                                    ->placeholder('Seleccione la hora de fin')
                                    ->nullable(),
                                TextInput::make('whatsapp_notify')
                                    ->label('Notificación de WhatsApp')
                                    ->placeholder('Ingrese el número para notificaciones de WhatsApp')
                                    ->nullable(),
                                FileUpload::make('logo')
                                   ->label('Logo Institucional')
                                    ->image()
                                    ->imageEditor() // Permite recortar el logo
                                    ->directory('settings')
                                    ->columnSpanFull(), // El logo ocupa todo el ancho
            ]);
                    
           
    }
}

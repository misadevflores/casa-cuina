<?php

namespace App\Filament\Resources\CustomLinks\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\IconPicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use Filament\Forms\Components\Toggle;
use Wallacemartinss\FilamentIconPicker\Forms\Components\IconPickerField;
use Filament\Forms\Components\Select;


class CustomLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Grid::make(2)
                    ->schema([
                        Section::make('Configuración del Link')
                            ->schema([
                                Grid::make(1)
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Nombre del enlase')
                                            ->placeholder('Ej: Reservar Ahora')
                                            ->required()
                                            ->live()
                                            ->maxLength(255),

                                      // Cambia IconPickerField por IconPicker
                                        IconPickerField::make('icon')
                                            ->label('Selecciona un icono')
                                            ->modalSize('6xl') 
                                            ->placeholder('Choose an icon...')
                                            // Asegúrate de que el set 'lucide' esté instalado en tu proyecto
                                            ->searchable(true)
                                            ->showSetFilter(true)
                                            ->required(),
                                


                                        TextInput::make('url')
                                            ->label('URL')
                                            ->placeholder('https://ejemplo.com')
                                            ->url()
                                            // ->default('#')
                                            ->required()
                                            ->prefixIcon('heroicon-m-link') // Añade un icono de Heroicons
                                            ->helperText('Copia y pega el link a donde quiera que se redirija')
                                            ->maxLength(255),

                                       

                                      Select::make('variant')
                                            ->label('Tipo de color')
                                            ->options([
                                                'light' => 'Light (Claro)',
                                                'black' => 'Black (Oscuro)',
                                            ])
                                            ->default('light')
                                            ->live()
                                            ->helperText('Determina el color del botón o del icono en la interfaz pública.')
                                            ->hint('Visualización')
                                            ->hintIcon('heroicon-m-paint-brush'),

                                        TextInput::make('order')
                                            ->label('Orden')
                                            ->numeric()
                                            ->default(0),

                                        Toggle::make('type')
                                            ->label('Tipo  (interno/externo')
                                            ->default(true),

                                        Toggle::make('is_active')
                                            ->label('Activo')
                                            ->default(true),

                                       
                                    ]),
                            ]),

                        Section::make('Vista Previa del Móvil')
                            ->schema([
                                Placeholder::make('preview')
                                    ->content(function ($get) {
                                        return view('filament.components.phone-preview', [
                                            'title' => $get('title'),
                                            'url' => $get('url'),
                                            'variant' => $get('variant'),
                                            'description' => $get('description'),
                                        ]);
                                    })
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

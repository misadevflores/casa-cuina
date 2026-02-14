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

                                        // IconPicker::make('icon')
                                        //     ->label('Icono')
                                        //     ->placeholder('Selecciona un icono')
                                        //     ->sets(['lucide'])
                                        //     ->searchable()
                                        //     ->live()
                                        //     ->required(),
                                        IconPickerField::make('icon')
                                       ->label('Select an Icon')
                                            ->searchable()
                                            ->live()
                                            // ->sets(['lucide'])
                                            // ->preload() // Carga los iconos al abrir para evitar que se rompa el layout
                                            ->modalSize('4xl')
                                            ->columns([
                                                'default' => 4,
                                                'lg' => 8,
                                            ])
                                            ->required(),


                                        TextInput::make('url')
                                            ->label('URL')
                                            ->placeholder('https://ejemplo.com')
                                            ->url()
                                            // ->default('#')
                                            ->required()
                                            ->maxLength(255),

                                        Textarea::make('description')
                                            ->label('Descripción')
                                            ->placeholder('Descripción opcional del link')
                                            ->maxLength(500),

                                        Toggle::make('is_active')
                                            ->label('Activo')
                                            ->default(true),

                                        TextInput::make('order')
                                            ->label('Orden')
                                            ->numeric()
                                            ->default(0),

                                        Toggle::make('type')
                                            ->label('Tipo')
                                            ->default(true),

                                        Select::make('variant')
                                            ->label('Variante')
                                            ->options([
                                                'light' => 'Light',
                                                'black' => 'Black',
                                            ])
                                            ->default('light')
                                            ->live(),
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

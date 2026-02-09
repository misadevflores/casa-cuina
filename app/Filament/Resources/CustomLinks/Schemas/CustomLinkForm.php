<?php

namespace App\Filament\Resources\CustomLinks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use WallaceMartinss\FilamentIconPicker\Forms\Components\IconPicker;
use Filament\Forms\Components\Placeholder;

class CustomLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        Section::make('Configuración del Link')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('Título del Link')
                                            ->placeholder('Ej: Reservar Ahora')
                                            ->required()
                                            ->live()
                                            ->maxLength(255),

                                        IconPicker::make('icon')
                                            ->label('Icono')
                                            ->placeholder('Selecciona un icono')
                                            ->sets(['lucide'])
                                            ->searchable()
                                            ->live()
                                            ->required(),

                                        Forms\Components\TextInput::make('url')
                                            ->label('URL')
                                            ->placeholder('https://ejemplo.com')
                                            ->url()
                                            ->required()
                                            ->maxLength(255),

                                        Forms\Components\Textarea::make('description')
                                            ->label('Descripción')
                                            ->placeholder('Descripción opcional del link')
                                            ->maxLength(500),

                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Activo')
                                            ->default(true),

                                        Forms\Components\TextInput::make('order')
                                            ->label('Orden')
                                            ->numeric()
                                            ->default(0),

                                        Forms\Components\Toggle::make('type')
                                            ->label('Tipo')
                                            ->default(true),

                                        Forms\Components\Select::make('variant')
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

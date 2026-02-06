<?php

namespace App\Filament\Resources\CustomLinks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
//use Filament\Schemas\Components\ViewField;
use CoolSam\FilamentIconPicker\Forms\Components\IconPicker;
use Filament\Forms\Components\View; 
// O si quieres usar el campo que se enlaza al estado:
use Filament\Forms\Components\ViewField;

class CustomLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
              Grid::make(12) // Dividimos en 2 columnas
                    ->schema([
                        // Columna 1: El Formulario
                        Section::make('Configuración del Link')
                            ->columnSpan(['default' => 12, 'lg' => 7]) // 7 de 12 = 58.33% approx 60%
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Título')
                                    ->required()
                                    ->live() // Hace que se actualice la vista al escribir
                                    ->maxLength(255),

                                    // IconPicker::make('icon')
                                    //     ->label('Icono')
                                    //     ->live(),

                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->url()
                                    ->maxLength(255),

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
                                    ->options(['light' => 'Light', 'black' => 'Black'])
                                    ->default('light')
                                    ->live(),
                            ]),

                        // Columna 2: La Vista Previa (Celular)
                          Section::make('Vista Previa')
                            ->columnSpan(['default' => 12, 'lg' => 5])
                            ->schema([
                                ViewField::make('preview')
                                    ->view('filament.components.phone-preview')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            
            ]);
    }
}

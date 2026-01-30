<?php

namespace App\Filament\Resources\CustomLinks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use CoolSam\FilamentIconPicker\Forms\Components\IconPicker;
class CustomLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               
                Forms\Components\TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),

                 Forms\Components\TextInput::make('icon')
                    ->label('Icono (emoji)')
                    ->maxLength(10)
                    ->placeholder('📅 🍽️ 🍷 ☕ 🎁'),

                Forms\Components\TextInput::make('url')
                    ->label('URL')
                    ->nullable()
                    ->url(),

                Forms\Components\Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),

                Forms\Components\TextInput::make('order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),
            
            ]);
    }
}

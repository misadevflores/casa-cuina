<?php

namespace App\Filament\Resources\CustomLinks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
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
                    ->required()
                    ->url()
                    ->maxLength(255),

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

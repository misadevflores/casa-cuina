<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('Monto')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('event')
                    ->label('Evento')
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Fecha')
                    ->date()
                    ->sortable(),
                TextColumn::make('amount_guests')
                    ->label('Invitados')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Inicio')
                    ->time(),
                TextColumn::make('end_time')
                    ->label('Fin')
                    ->time(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Actions\ViewAction::make()->modal(),
                \Filament\Actions\EditAction::make()->modal(),
            ])
            ->recordAction('view')
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }
}

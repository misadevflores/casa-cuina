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
            ->defaultSort('created_at', 'desc')
            ->defaultSort('date', 'desc')
            ->paginated([10])
            ->poll('5s')
            ->columns([
                TextColumn::make('index')
                    ->label('#')
                    ->rowIndex(),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable()
                    ->color(fn ($record) => $record->isLatest ? 'danger' : null),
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
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('amount_guests')
                    ->label('Invitados')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Inicio')
                    ->time('H:i'),
                TextColumn::make('end_time')
                    ->label('Fin')
                    ->time('H:i'),
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->modal(),
                EditAction::make()->modal(),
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

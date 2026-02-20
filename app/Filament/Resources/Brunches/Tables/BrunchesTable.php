<?php

namespace App\Filament\Resources\Brunches\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BrunchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date_branch', 'desc')
            ->defaultSort('start_time', 'desc')
            ->paginated([10, 25, 50, 100])
            ->columns([
                ViewColumn::make('name')
                    ->label('Nombre')
                    ->view('filament.tables.columns.name-with-badge')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('amount')
                    ->label('Monto')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('service_type')
                    ->label('Tipo')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('date_branch')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('start_time')
                    ->label('Hora')
                    ->time('H:i')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('price')
                    ->label('Precio')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Precio')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('service_type')
                    ->label('Tipo')
                    ->options([
                        'Buffet' => 'Buffet',
                        'Brunch' => 'Brunch',
                        'Evento' => 'Evento',
                    ]),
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

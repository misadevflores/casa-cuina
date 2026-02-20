<?php

namespace App\Filament\Resources\Brunches\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BrunchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->defaultSort('date_branch', 'desc')
            ->defaultSort('start_time', 'desc')
            ->paginated([10])
            ->poll('5s')
            ->columns([
                TextColumn::make('index')
                    ->label('#')
                    ->rowIndex(),
                TextColumn::make('code')
                    ->label('Código')
                    ->searchable()
                    ->sortable()
                    ->color(fn ($record) => $record->isLatest ? 'danger' : null),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label('Estado')
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'waiting_payment',
                        'success' => 'paid',
                        'primary' => 'confirmed',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'pending' => 'Pendiente',
                        'waiting_payment' => 'Esperando Pago',
                        'paid' => 'Pagado',
                        'confirmed' => 'Confirmado',
                        default => $state,
                    }),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('amount')
                    ->label('Invitados')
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
                    ->money('BOB')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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

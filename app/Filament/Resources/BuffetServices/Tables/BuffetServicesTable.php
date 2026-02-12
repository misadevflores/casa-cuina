<?php

namespace App\Filament\Resources\BuffetServices\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;

class BuffetServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
            ->label('Tipo')
            ->searchable()
            ->sortable(),

            TextColumn::make('start_time')
                ->label('Inicio')
                ->time('H:i')
                ->sortable(),

            TextColumn::make('end_time')
                ->label('Fin')
                ->time('H:i')
                ->sortable(),

            TextColumn::make('starting_quantity')
                ->label('Cant. Inicial')
                ->numeric()
                ->sortable(),

            TextColumn::make('ending_quantity')
                ->label('Cant. Final')
                ->numeric()
                ->sortable(),

            // Usamos IconColumn para que sea visualmente claro
            IconColumn::make('exception_status')
                ->label('Excepción')
                ->boolean(),

            // ToggleColumn permite activar/desactivar directamente desde la lista
            ToggleColumn::make('is_active')
                ->label('Activo'),
            ])
            ->filters([
                Filter::make('type')
                    ->form([
                        TextInput::make('type')
                            ->label('Tipo'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when($data['type'], fn ($query) => $query->where('type', 'like', '%' . $data['type'] . '%'));
                    }),
            ])
            ->recordActions([
                ViewAction::make()->modal(),
                EditAction::make()->modal(),
            ])
            ->recordAction('view')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

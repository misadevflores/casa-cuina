<?php

namespace App\Filament\Resources\CustomLinks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReorderAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order', 'asc')
            ->columns([
                TextColumn::make('icon')
                    ->label('Icono')
                    ->sortable()
                    ->searchable(),
                    // ->icon(),

                TextColumn::make('title')
                    ->label('Título')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('url')
                    ->label('URL')
                    ->sortable()
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->url)
                    ->url(fn ($record) => $record->url)
                    ->openUrlInNewTab(),

                TextColumn::make('order')
                    ->label('Orden')
                    ->sortable()
                    ->alignCenter()
                    ->width('80px'),

                TextColumn::make('is_active')
                    ->label('Estado')
                    ->sortable()
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Activo' : 'Inactivo'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // ReorderAction::make(),
            ])
            
            ->recordActions([
                \Filament\Actions\ViewAction::make()->modal(),
                EditAction::make(),
            ])
            ->recordAction('view')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

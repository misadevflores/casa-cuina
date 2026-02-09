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

class BuffetServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->label('Tipo')
                    ->searchable(),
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
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

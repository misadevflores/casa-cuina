<?php

namespace App\Filament\Resources\Brunches;

use App\Filament\Resources\Brunches\Pages\CreateBrunch;
use App\Filament\Resources\Brunches\Pages\EditBrunch;
use App\Filament\Resources\Brunches\Pages\ListBrunches;
use App\Filament\Resources\Brunches\Schemas\BrunchForm;
use App\Filament\Resources\Brunches\Tables\BrunchesTable;
use App\Models\Brunch;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BrunchResource extends Resource
{
    protected static ?string $model = Brunch::class;
    protected static UnitEnum|string|null $navigationGroup = 'Reservas';
    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCake;

    protected static ?string $navigationLabel = 'Brunches';

    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $modelLabel = 'Brunch';
    protected static ?string $pluralModelLabel = 'Brunches';

    public static function form(Schema $schema): Schema
    {
        return BrunchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BrunchesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBrunches::route('/'),
            'create' => CreateBrunch::route('/create'),
            'edit' => EditBrunch::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return Brunch::whereDate('date_branch', today())->count();
    }
}

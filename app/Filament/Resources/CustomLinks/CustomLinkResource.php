<?php

namespace App\Filament\Resources\CustomLinks;

use App\Filament\Resources\CustomLinks\Pages\CreateCustomLink;
use App\Filament\Resources\CustomLinks\Pages\EditCustomLink;
use App\Filament\Resources\CustomLinks\Pages\ListCustomLinks;
use App\Filament\Resources\CustomLinks\Schemas\CustomLinkForm;
use App\Filament\Resources\CustomLinks\Tables\CustomLinksTable;
use App\Models\CustomLink;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CustomLinkResource extends Resource
{
    protected static ?string $model = CustomLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?string $navigationLabel = 'Enlaces';
    protected static ?int $navigationSort = 2;
    protected static UnitEnum|string|null $navigationGroup = 'Configuracion';
    protected static ?string $recordTitleAttribute = 'CustomLink';
    protected static ?string $pluralModelLabel = 'Enlaces';

    public static function form(Schema $schema): Schema
    {
        return CustomLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomLinksTable::configure($table);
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
            'index' => ListCustomLinks::route('/'),
            'create' => CreateCustomLink::route('/create'),
            'edit' => EditCustomLink::route('/{record}/edit'),
        ];
    }
}

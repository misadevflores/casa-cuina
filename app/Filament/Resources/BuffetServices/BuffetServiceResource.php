<?php

namespace App\Filament\Resources\BuffetServices;

use App\Filament\Resources\BuffetServices\Pages\CreateBuffetService;
use App\Filament\Resources\BuffetServices\Pages\EditBuffetService;
use App\Filament\Resources\BuffetServices\Pages\ListBuffetServices;
use App\Filament\Resources\BuffetServices\Schemas\BuffetServiceForm;
use App\Filament\Resources\BuffetServices\Tables\BuffetServicesTable;
use App\Models\BuffetService;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BuffetServiceResource extends Resource
{
    protected static ?string $model = BuffetService::class;

   protected static UnitEnum|string|null $navigationGroup = 'Configuracion';

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Configuracion brunch';
    protected static ?string $modelLabel = 'Configuracion brunch';
    protected static ?string $pluralModelLabel = 'Configuraciones brunches';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    public static function form(Schema $schema): Schema
    {
        return BuffetServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BuffetServicesTable::configure($table);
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
            'index' => ListBuffetServices::route('/'),
            'edit' => EditBuffetService::route('/{record}/edit'),
        ];
    }
}

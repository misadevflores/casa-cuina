<?php

namespace App\Filament\Resources\EventServices;

use App\Filament\Resources\EventServices\Pages\CreateEventService;
use App\Filament\Resources\EventServices\Pages\EditEventService;
use App\Filament\Resources\EventServices\Pages\ListEventServices;
use App\Filament\Resources\EventServices\Schemas\EventServiceForm;
use App\Filament\Resources\EventServices\Tables\EventServicesTable;
use App\Models\EventService;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventServiceResource extends Resource
{
    protected static ?string $model = EventService::class;

    protected static UnitEnum|string|null $navigationGroup = 'Configuracion';

    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Configuracion Evento';
    protected static ?string $modelLabel = 'Configuracion Eventos';
    protected static ?string $pluralModelLabel = 'Configuraciones Eventos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    public static function form(Schema $schema): Schema
    {
        return EventServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventServicesTable::configure($table);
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
            'index' => ListEventServices::route('/'),
            'edit' => EditEventService::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\EventChecklists;

use App\Filament\Resources\EventChecklists\Pages\CreateEventChecklist;
use App\Filament\Resources\EventChecklists\Pages\EditEventChecklist;
use App\Filament\Resources\EventChecklists\Pages\ListEventChecklists;
use App\Filament\Resources\EventChecklists\Schemas\EventChecklistForm;
use App\Filament\Resources\EventChecklists\Tables\EventChecklistsTable;
use App\Models\EventChecklist;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventChecklistResource extends Resource
{
    protected static ?string $model = EventChecklist::class;

    // En EventChecklistResource, EventServiceResource y BuffetServiceResource
    protected static UnitEnum|string|null $navigationGroup = 'Ajuste de Formulario';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Equipamiento Técnico';
    protected static ?string $modelLabel = 'Equipamiento Técnico';
    protected static ?string $pluralModelLabel = 'Equipamientos Técnicos';

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    public static function form(Schema $schema): Schema
    {
        return EventChecklistForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventChecklistsTable::configure($table);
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
            'index' => ListEventChecklists::route('/'),
            'create' => CreateEventChecklist::route('/create'),
            'edit' => EditEventChecklist::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Unitusahas;

use App\Filament\Resources\Unitusahas\Pages\CreateUnitusaha;
use App\Filament\Resources\Unitusahas\Pages\EditUnitusaha;
use App\Filament\Resources\Unitusahas\Pages\ListUnitusahas;
use App\Filament\Resources\Unitusahas\Schemas\UnitusahaForm;
use App\Filament\Resources\Unitusahas\Tables\UnitusahasTable;
use App\Models\Unitusaha;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UnitusahaResource extends Resource
{
    protected static ?string $model = Unitusaha::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Unitusaha';

    public static function form(Schema $schema): Schema
    {
        return UnitusahaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UnitusahasTable::configure($table);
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
            'index' => ListUnitusahas::route('/'),
            'create' => CreateUnitusaha::route('/create'),
            'edit' => EditUnitusaha::route('/{record}/edit'),
        ];
    }
}

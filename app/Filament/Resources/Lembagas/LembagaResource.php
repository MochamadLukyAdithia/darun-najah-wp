<?php

namespace App\Filament\Resources\Lembagas;

use App\Filament\Resources\Lembagas\Pages\CreateLembaga;
use App\Filament\Resources\Lembagas\Pages\EditLembaga;
use App\Filament\Resources\Lembagas\Pages\ListLembagas;
use App\Filament\Resources\Lembagas\Schemas\LembagaForm;
use App\Filament\Resources\Lembagas\Tables\LembagasTable;
use App\Models\Lembaga;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LembagaResource extends Resource
{
    protected static ?string $model = Lembaga::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Lembaga';

    public static function form(Schema $schema): Schema
    {
        return LembagaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LembagasTable::configure($table);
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
            'index' => ListLembagas::route('/'),
            'create' => CreateLembaga::route('/create'),
            'edit' => EditLembaga::route('/{record}/edit'),
        ];
    }
}

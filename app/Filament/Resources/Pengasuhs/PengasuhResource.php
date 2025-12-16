<?php

namespace App\Filament\Resources\Pengasuhs;

use App\Filament\Resources\Pengasuhs\Pages\CreatePengasuh;
use App\Filament\Resources\Pengasuhs\Pages\EditPengasuh;
use App\Filament\Resources\Pengasuhs\Pages\ListPengasuhs;
use App\Filament\Resources\Pengasuhs\Schemas\PengasuhForm;
use App\Filament\Resources\Pengasuhs\Tables\PengasuhsTable;
use App\Models\Pengasuh;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PengasuhResource extends Resource
{
    protected static ?string $model = Pengasuh::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Pengasuh';

    public static function form(Schema $schema): Schema
    {
        return PengasuhForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengasuhsTable::configure($table);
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
            'index' => ListPengasuhs::route('/'),
            'create' => CreatePengasuh::route('/create'),
            'edit' => EditPengasuh::route('/{record}/edit'),
        ];
    }
}

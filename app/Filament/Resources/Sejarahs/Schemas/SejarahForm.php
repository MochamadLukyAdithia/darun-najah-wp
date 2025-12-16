<?php

namespace App\Filament\Resources\Sejarahs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class SejarahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('deskripsi')
                    ->default(null)
                    ->rows(5)
                    ->columnSpanFull(),
                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('sejarahs')
                    ->columnSpanFull(),
            ]);
    }
}

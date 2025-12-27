<?php

namespace App\Filament\Resources\Ekstrakulikulers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class EkstrakulikulerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_ekskul')
                    ->required(),
                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('ekstrakulikuler')
                    ->visibility('public')
                    ->imageEditor()
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('deskripsi')
                    ->default(null)
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }
}

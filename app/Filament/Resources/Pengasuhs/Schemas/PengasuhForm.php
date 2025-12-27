<?php

namespace App\Filament\Resources\Pengasuhs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class PengasuhForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_lengkap')
                    ->required(),
                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('pengasuhs')
                    ->required()
                    ->visibility('public')
                    ->maxSize(10000)
                    ->columnSpanFull(),
                TextInput::make('jabatan')
                    ->required(),
            ]);
    }
}

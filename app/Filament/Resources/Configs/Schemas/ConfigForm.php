<?php

namespace App\Filament\Resources\Configs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

class ConfigForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('gambar')
                    ->disk('public')
                    ->directory('configs')
                    ->label('video')
                    ->required(),
                TextInput::make('visi')
                    ->label('Visi')
                    ->required(),
                TextInput::make('misi')
                    ->label('Misi')
                    ->required(),
            ]);
    }
}

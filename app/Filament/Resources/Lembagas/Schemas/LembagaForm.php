<?php

namespace App\Filament\Resources\Lembagas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class LembagaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('lembagas')
                    ->columnSpanFull(),
                 Select::make('kategori')
                    ->label('Kategori Lembaga')
                    ->options([
                        'Formal' => 'Formal',
                        'Non-Formal' => 'Non-Formal',
                    ])
                    ->required(),
            ]);
    }
}

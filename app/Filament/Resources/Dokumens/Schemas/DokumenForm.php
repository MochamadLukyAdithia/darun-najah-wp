<?php

namespace App\Filament\Resources\Dokumens\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DokumenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->label('Judul Dokumen')
                    ->required()
                    ->maxLength(255),

                Select::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'ppdb' => 'PPDB',
                        'psb' => 'PSB',
                        'pengumuman' => 'Pengumuman',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),

                FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->disk('public')
                    ->directory('dokumen')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->visibility('public')
                    ->maxSize(5120) // 5MB
                    ->required(),
            ]);
    }
}

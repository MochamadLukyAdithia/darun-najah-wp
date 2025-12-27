<?php

namespace App\Filament\Resources\Prestasis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PrestasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_siswa')
                    ->required()
                    ->maxLength(255),

                    
                TextInput::make('nama_prestasi')
                    ->required()
                    ->maxLength(255),
                    
                TextInput::make('nama_penyelenggara')
                    ->required()
                    ->maxLength(255),

                Select::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'Akademik' => 'Akademik',
                        'Non-Akademik' => 'Non-Akademik',
                    ])
                    ->required()
                    
                    ->searchable()
                    ->native(false),
              Select::make('tingkat')
                    ->label('Tingkat')
                    ->options([
                        'Sekolah' => 'Sekolah',
                        'Kecamatan' => 'Kecamatan',
                        'Kabupaten' => 'Kabupaten',
                        'Provinsi' => 'Provinsi',
                        'Nasional' => 'Nasional',
                        'Internasional' => 'Internasional',
                    ])
                    ->required()
                    ->searchable()
                    ->native(false),
                    
                FileUpload::make('gambar')
                ->image()
                ->disk('public')
                ->directory('prestasi')
                ->visibility('public')
                ->required()
                ->imageEditor()
                    ->columnSpanFull()
                    ->panelLayout('compact'),
                Textarea::make('deskripsi')
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }
}

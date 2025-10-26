<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\StaffPosition;

    class StaffForm
    {
        public static function configure(Schema $schema): Schema
        {
            return $schema
                ->components([
                    TextInput::make('fullname')
                        ->required(),

                    FileUpload::make('picture')
                    ->label('Foto')
                    ->image() // hanya izinkan file gambar
                    ->directory('staffs') // folder di storage/app/public/staffs
                    ->disk('public') // gunakan disk 'public'
                    ->visibility('public') // pastikan bisa diakses lewat URL
                    ->maxSize(2048) // maksimal 2 MB
                    ->required(),

                    Select::make('position_id')
                        ->label('Jabatan')
                        ->options(StaffPosition::pluck('name', 'id'))
                        ->searchable()
                        ->required(),
                ]);
        }
    }

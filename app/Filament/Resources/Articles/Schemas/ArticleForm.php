<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('writer')
                    ->required(),
                TextInput::make('publisher')
                    ->required(),
                DatePicker::make('published_date')
                    ->required(),
                FileUpload::make('article')
                    ->label('Article')
                    ->acceptedFileTypes(['application/pdf'])// hanya izinkan file pdf
                    ->directory('articles') // folder di storage/app/public/articles
                    ->disk('public') // gunakan disk 'public'
                    ->visibility('public') // pastikan bisa diakses lewat URL
                    ->maxSize(35840) // maksimal 35 MB
                    ->required(),
            ]);
    }
}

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
                    FileUpload::make('gambar')
                      ->label('Gambar')
                      ->image()
                      ->directory('articles') 
                      ->disk('public') 
                      ->visibility('public') 
                      ->maxSize(5120) 
                      ->required(),
                FileUpload::make('article')
                    ->label('Article')
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('articles') 
                    ->disk('public') 
                    ->visibility('public') 
                    ->maxSize(35840) 
                    ->required(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Sosmeds\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SosmedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('instagram')
                    ->default(null),
                TextInput::make('facebook')
                    ->default(null),
                TextInput::make('youtube')
                    ->default(null),
                TextInput::make('tiktok')
                    ->default(null),
                TextInput::make('shopee')
                    ->default(null),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->default(null),
                TextInput::make('whatsapp')
                    ->default(null),
                TextInput::make('gmaps')
                    ->default(null),
            ]);
    }
}

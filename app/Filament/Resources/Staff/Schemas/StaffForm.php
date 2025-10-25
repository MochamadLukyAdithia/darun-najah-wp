<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('fullname')
                    ->required(),
                TextInput::make('picture'),
                TextInput::make('position_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}

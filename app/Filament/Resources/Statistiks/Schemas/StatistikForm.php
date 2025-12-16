<?php

namespace App\Filament\Resources\Statistiks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StatistikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('santri_putra')
                    ->required()
                    ->numeric(),
                TextInput::make('santri_putri')
                    ->required()
                    ->numeric(),
                TextInput::make('lembaga_pendidikan')
                    ->required()
                    ->numeric(),
                TextInput::make('pengajar')
                    ->required()
                    ->numeric(),
                TextInput::make('ekstra_kurikuler')
                    ->required()
                    ->numeric(),
                TextInput::make('unit_usaha')
                    ->required()
                    ->numeric(),
            ]);
    }
}

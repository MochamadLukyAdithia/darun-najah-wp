<?php

namespace App\Filament\Resources\Configs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

use Filament\Tables\Table;

class ConfigsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')
                    ->getStateUsing(fn ($record) => $record->gambar ? asset('storage/' . $record->gambar) : null)
                    ->square()
                    ->size(100)
                    ->label('Video'),
                TextColumn::make('visi')
                    ->label('Visi')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('misi')
                    ->label('Misi')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Statistiks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StatistiksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('santri_putra')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('santri_putri')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lembaga_pendidikan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('pengajar')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ekstra_kurikuler')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('unit_usaha')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

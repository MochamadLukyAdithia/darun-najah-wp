<?php

namespace App\Filament\Resources\Unitusahas\Pages;

use App\Filament\Resources\Unitusahas\UnitusahaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUnitusahas extends ListRecords
{
    protected static string $resource = UnitusahaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

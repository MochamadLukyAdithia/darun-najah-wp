<?php

namespace App\Filament\Resources\Unitusahas\Pages;

use App\Filament\Resources\Unitusahas\UnitusahaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUnitusaha extends EditRecord
{
    protected static string $resource = UnitusahaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

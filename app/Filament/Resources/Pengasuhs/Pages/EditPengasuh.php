<?php

namespace App\Filament\Resources\Pengasuhs\Pages;

use App\Filament\Resources\Pengasuhs\PengasuhResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPengasuh extends EditRecord
{
    protected static string $resource = PengasuhResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

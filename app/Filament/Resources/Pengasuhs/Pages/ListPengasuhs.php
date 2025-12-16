<?php

namespace App\Filament\Resources\Pengasuhs\Pages;

use App\Filament\Resources\Pengasuhs\PengasuhResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengasuhs extends ListRecords
{
    protected static string $resource = PengasuhResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

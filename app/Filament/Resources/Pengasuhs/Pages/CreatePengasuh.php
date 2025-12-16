<?php

namespace App\Filament\Resources\Pengasuhs\Pages;

use App\Filament\Resources\Pengasuhs\PengasuhResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePengasuh extends CreateRecord
{
    protected static string $resource = PengasuhResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

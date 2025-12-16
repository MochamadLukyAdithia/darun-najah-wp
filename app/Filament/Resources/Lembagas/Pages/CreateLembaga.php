<?php

namespace App\Filament\Resources\Lembagas\Pages;

use App\Filament\Resources\Lembagas\LembagaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLembaga extends CreateRecord
{
    protected static string $resource = LembagaResource::class;
    protected function getRedirectUrl(): string{
        return $this->getResource()::getUrl('index');
    }
}

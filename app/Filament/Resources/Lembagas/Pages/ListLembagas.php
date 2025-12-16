<?php

namespace App\Filament\Resources\Lembagas\Pages;

use App\Filament\Resources\Lembagas\LembagaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLembagas extends ListRecords
{
    protected static string $resource = LembagaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Staff;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $staff = Staff::find($data['staff_id']);

        return array_merge($data, [
            'password' => bcrypt('password'),
            'name' => $staff?->fullname ?? 'Unknown Staff',
        ]);
    }
}

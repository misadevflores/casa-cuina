<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Extract roles from data
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        // Store roles temporarily for afterCreate
        $this->roles = $roles;

        return $data;
    }

    protected function afterCreate(): void
    {
        // Assign roles to the created user
        if (isset($this->roles) && !empty($this->roles)) {
            $this->record->assignRole($this->roles);
        }
    }
}

<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Extract roles from data
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        // Store roles temporarily for afterSave
        $this->roles = $roles;

        return $data;
    }

    protected function afterSave(): void
    {
        // Sync roles to the updated user
        if (isset($this->roles)) {
            $this->record->syncRoles($this->roles);
        }
    }
}

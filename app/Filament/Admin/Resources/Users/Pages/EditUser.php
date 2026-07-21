<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['roles'] = $this->record->roles->pluck('name')->toArray();

        $permissions = $this->record->permissions->pluck('name');
        $data['resource_permissions'] = $permissions
            ->filter(fn (string $permission): bool => ! str_starts_with($permission, 'domain:'))
            ->values()
            ->toArray();
        $data['domain_permissions'] = $permissions
            ->filter(fn (string $permission): bool => str_starts_with($permission, 'domain:'))
            ->values()
            ->toArray();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $roles = $data['roles'] ?? [];
        $resourcePermissions = $data['resource_permissions'] ?? [];
        $domainPermissions = $data['domain_permissions'] ?? [];

        unset($data['roles'], $data['resource_permissions'], $data['domain_permissions']);

        $record->update($data);

        $record->syncRoles($roles);

        $permissionNames = [...$resourcePermissions, ...$domainPermissions];
        $permissions = Permission::whereIn('name', $permissionNames)->get();
        $record->syncPermissions($permissions);

        return $record;
    }
}

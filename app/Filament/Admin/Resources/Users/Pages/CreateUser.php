<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $roles = $data['roles'] ?? [];
        $resourcePermissions = $data['resource_permissions'] ?? [];
        $domainPermissions = $data['domain_permissions'] ?? [];

        unset($data['roles'], $data['resource_permissions'], $data['domain_permissions']);

        $record = static::getModel()::create($data);

        $record->syncRoles($roles);

        $permissionNames = [...$resourcePermissions, ...$domainPermissions];
        $permissions = Permission::whereIn('name', $permissionNames)->get();
        $record->syncPermissions($permissions);

        return $record;
    }
}

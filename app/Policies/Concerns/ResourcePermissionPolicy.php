<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait ResourcePermissionPolicy
{
    /**
     * Perform pre-authorization checks.
     *
     * Admins bypass all resource permission checks.
     */
    public function before(User $user): ?bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    /**
     * Get the resource permission name.
     * Each policy must implement this to return its specific permission.
     */
    abstract protected function getResourcePermission(): string;

    /**
     * Check if the user has the resource permission.
     *
     * Uses getAllPermissions() to avoid throwing PermissionDoesNotExist
     * when checking permissions the user doesn't have.
     */
    protected function hasResourcePermission(User $user): bool
    {
        return $user->getAllPermissions()
            ->pluck('name')
            ->contains($this->getResourcePermission());
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can force delete the model.
     */
    public function forceDelete(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }

    /**
     * Determine whether the user can force delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $this->hasResourcePermission($user);
    }
}

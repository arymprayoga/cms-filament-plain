<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class UserPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'user';
    }
}

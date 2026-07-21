<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class ContactPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'contact';
    }
}

<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class EmailSettingPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'email_setting';
    }
}

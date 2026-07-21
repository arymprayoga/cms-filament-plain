<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class BusinessApplicationPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'business_application';
    }
}

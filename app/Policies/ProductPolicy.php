<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class ProductPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'product';
    }
}

<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class CategoryPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'category';
    }
}

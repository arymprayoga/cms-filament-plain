<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class MilestonePolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'milestone';
    }
}

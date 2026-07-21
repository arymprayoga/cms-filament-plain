<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class HomeSectionPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'home_section';
    }
}

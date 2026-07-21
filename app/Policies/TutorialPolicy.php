<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class TutorialPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'tutorial';
    }
}

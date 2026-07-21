<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class HowToGuidePolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'how_to_guide';
    }
}

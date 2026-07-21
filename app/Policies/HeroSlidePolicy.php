<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class HeroSlidePolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'hero_slide';
    }
}

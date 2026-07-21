<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class SocialMediaPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'social_media';
    }
}

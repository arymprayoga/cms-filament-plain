<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class PromotionBannerPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'promotion_banner';
    }
}

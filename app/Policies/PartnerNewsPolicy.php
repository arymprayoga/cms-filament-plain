<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class PartnerNewsPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'partner_news';
    }
}

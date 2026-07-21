<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class KolPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'kol';
    }
}

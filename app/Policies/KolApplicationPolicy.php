<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class KolApplicationPolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'kol_application';
    }
}

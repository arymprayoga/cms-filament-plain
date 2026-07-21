<?php

namespace App\Policies;

use App\Policies\Concerns\ResourcePermissionPolicy;

class ArticlePolicy
{
    use ResourcePermissionPolicy;

    protected function getResourcePermission(): string
    {
        return 'article';
    }
}

<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Policies;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Contracts\Auth\Authenticatable;

class PagePolicy
{
    use HandlesAuthorization;

    /**
     * Host applications can override this policy or use Gates.
     * Default: any authenticated user can manage pages.
     * In production you should tighten these rules.
     */

    public function viewAny(?Authenticatable $user): bool
    {

        return $user != null;
    }

    public function view(?Authenticatable $user, Page $page): bool
    {

        return $user != null;
    }

    public function create(?Authenticatable $user): bool
    {

        return $user != null;
    }

    public function update(?Authenticatable $user, Page $page): bool
    {

        return $user != null;
    }

    public function delete(?Authenticatable $user, Page $page): bool
    {

        return $user != null;
    }

    public function publish(?Authenticatable $user, Page $page): bool
    {

        return $user !== null;
    }

    public function restore(?Authenticatable $user, Page $page): bool
    {

        return $user != null;
    }

    public function forceDelete(?Authenticatable $user, Page $page): bool
    {

        return $user != null;
    }
}

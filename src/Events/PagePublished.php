<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Events;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PagePublished
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public Page $page
    ) {}
}

<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Actions;

use AbdurRahaman\PageBuilder\Events\PagePublished;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Services\CacheService;
use Illuminate\Support\Facades\DB;

class PublishPageAction
{
    public function __construct(
        protected CacheService $cache,
        protected RenderPageAction $renderPage
    ) {}

    public function execute(Page $page): Page
    {
        return DB::transaction(function () use ($page) {
            $page->publish();

            $this->cache->forget($page);
            $this->renderPage->store($page->fresh());

            event(new PagePublished($page->fresh()));

            return $page->fresh();
        });
    }

    public function unpublish(Page $page): Page
    {
        return DB::transaction(function () use ($page) {
            $page->unpublish();
            $this->cache->forget($page);

            return $page->fresh();
        });
    }
}

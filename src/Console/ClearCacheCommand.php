<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Console;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Services\CacheService;
use Illuminate\Console\Command;

class ClearCacheCommand extends Command
{
    protected $signature = 'pagebuilder:clear-cache
                            {--page= : Clear cache for a specific page ID}
                            {--all : Clear rendered_content for all pages as well}';

    protected $description = 'Clear page builder rendered HTML cache';

    public function handle(CacheService $cache): int
    {
        $pageId = $this->option('page');

        if ($pageId) {
            $page = Page::find($pageId);
            if (! $page) {
                $this->error("Page [{$pageId}] not found.");

                return self::FAILURE;
            }
            $cache->forget($page);
            if ($this->option('all')) {
                $page->forceFill(['rendered_content' => null])->saveQuietly();
            }
            $this->info("Cache cleared for page #{$page->id}.");

            return self::SUCCESS;
        }

        $count = 0;
        Page::query()->orderBy('id')->chunkById(100, function ($pages) use ($cache, &$count) {
            foreach ($pages as $page) {
                $cache->forget($page);
                if ($this->option('all')) {
                    $page->forceFill(['rendered_content' => null])->saveQuietly();
                }
                $count++;
            }
        });

        $this->info("Cache cleared for {$count} page(s).");

        return self::SUCCESS;
    }
}

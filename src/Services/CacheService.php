<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Services;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    public function __construct(
        protected bool $enabled = true,
        protected int $ttl = 3600,
        protected string $keyPattern = 'pagebuilder.page.{id}'
    ) {}

    public function get(Page $page): ?string
    {
        if (! $this->enabled) {
            return null;
        }

        return Cache::get($this->key($page));
    }

    public function put(Page $page, string $html): void
    {
        if (! $this->enabled) {
            return;
        }

        Cache::put($this->key($page), $html, $this->ttl);
    }

    public function forget(Page $page): void
    {
        Cache::forget($this->key($page));
    }

    public function flush(): void
    {
        // In a real app you might use tags. For simplicity we leave it to the host.
        // Host can call Cache::flush() or implement tag support.
    }

    protected function key(Page $page): string
    {
        return str_replace('{id}', (string) $page->id, $this->keyPattern);
    }
}

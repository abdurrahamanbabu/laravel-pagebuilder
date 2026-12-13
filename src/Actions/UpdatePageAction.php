<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Actions;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Services\CacheService;
use Illuminate\Support\Facades\DB;

class UpdatePageAction
{
    public function __construct(
        protected CacheService $cache,
        protected SaveRevisionAction $saveRevision,
        protected RenderPageAction $renderPage
    ) {}

    public function execute(Page $page, array $data, ?int $userId = null, bool $createRevision = true): Page
    {
        return DB::transaction(function () use ($page, $data, $userId, $createRevision) {
            if ($createRevision && $page->content) {
                $this->saveRevision->execute($page, $userId, 'Auto revision before update');
            }

            $page->fill([
                'title'           => $data['title'] ?? $page->title,
                'slug'            => $data['slug'] ?? $page->slug,
                'status'          => $data['status'] ?? $page->status,
                'seo_title'       => $data['seo_title'] ?? $page->seo_title,
                'seo_description' => $data['seo_description'] ?? $page->seo_description,
                'seo_keywords'    => $data['seo_keywords'] ?? $page->seo_keywords,
                'featured_image'  => $data['featured_image'] ?? $page->featured_image,
            ]);

            $contentChanged = array_key_exists('content', $data);

            if ($contentChanged) {
                $page->content = $data['content'];
                $page->rendered_content = null;
                $this->cache->forget($page);
            }

            if (($data['status'] ?? null) === 'published' && ! $page->published_at) {
                $page->published_at = now();
            }

            if (($data['status'] ?? null) === 'draft') {
                $page->published_at = null;
            }

            $page->save();

            // Re-render when content changed (or page is published)
            if ($contentChanged || $page->status === 'published') {
                $this->renderPage->store($page->fresh());
            }

            return $page->fresh();
        });
    }
}

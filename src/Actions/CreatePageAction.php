<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Actions;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatePageAction
{
    public function execute(array $data, ?int $userId = null): Page
    {
        return DB::transaction(function () use ($data, $userId) {
            $page = new Page();

            $page->title           = $data['title'];
            $page->slug            = $data['slug'] ?? Str::slug($data['title']);
            $page->status          = $data['status'] ?? 'draft';
            $page->seo_title       = $data['seo_title'] ?? null;
            $page->seo_description = $data['seo_description'] ?? null;
            $page->seo_keywords    = $data['seo_keywords'] ?? null;
            $page->featured_image  = $data['featured_image'] ?? null;
            $page->user_id         = $userId;
            $page->content         = $data['content'] ?? $page->getEmptyContentStructure();

            if (($data['status'] ?? 'draft') === 'published') {
                $page->published_at = now();
            }

            $page->save();

            return $page->fresh();
        });
    }
}

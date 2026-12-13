<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Actions;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DuplicatePageAction
{
    public function execute(Page $page, ?int $userId = null): Page
    {
        return DB::transaction(function () use ($page, $userId) {
            $copy = $page->replicate([
                'slug',
                'status',
                'published_at',
                'rendered_content',
            ]);

            $copy->title  = $page->title . ' (Copy)';
            $copy->slug   = $this->uniqueSlug($page->slug . '-copy');
            $copy->status = 'draft';
            $copy->published_at = null;
            $copy->rendered_content = null;
            $copy->user_id = $userId ?? $page->user_id;
            $copy->save();

            return $copy->fresh();
        });
    }

    protected function uniqueSlug(string $base): string
    {
        $slug = Str::slug($base);
        $original = $slug;
        $counter = 1;

        while (Page::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}

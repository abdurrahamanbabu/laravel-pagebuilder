<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Actions;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Models\PageRevision;

class SaveRevisionAction
{
    public function execute(Page $page, ?int $userId = null, ?string $note = null): PageRevision
    {
        return PageRevision::create([
            'page_id'    => $page->id,
            'content'    => $page->content,
            'user_id'    => $userId,
            'note'       => $note,
            'created_at' => now(),
        ]);
    }
}

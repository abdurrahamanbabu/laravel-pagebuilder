<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Console;

use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ListPagesCommand extends Command
{
    protected $signature = 'pagebuilder:list
                            {--status= : Filter by status (draft|published)}
                            {--limit=50 : Max rows}';

    protected $description = 'List page builder pages';

    public function handle(): int
    {
        $query = Page::query()->orderByDesc('updated_at');

        if ($status = $this->option('status')) {
            $query->where('status', $status);
        }

        $pages = $query->limit((int) $this->option('limit'))->get([
            'id', 'title', 'slug', 'status', 'published_at', 'updated_at',
        ]);

        if ($pages->isEmpty()) {
            $this->warn('No pages found.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Title', 'Slug', 'Status', 'Published', 'Updated'],
            $pages->map(fn (Page $p) => [
                $p->id,
                Str::limit($p->title, 40),
                $p->slug,
                $p->status,
                $p->published_at?->toDateTimeString() ?? '—',
                $p->updated_at?->toDateTimeString() ?? '—',
            ])->all()
        );

        return self::SUCCESS;
    }
}

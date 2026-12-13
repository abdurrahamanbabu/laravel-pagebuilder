<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Services;

use AbdurRahaman\PageBuilder\Models\PageTemplate;
use Illuminate\Support\Collection;

class TemplateManager
{
    public function all(?string $type = null): Collection
    {
        $query = PageTemplate::query()->latest();

        if ($type) {
            $query->ofType($type);
        }

        return $query->get();
    }

    public function find(int $id): ?PageTemplate
    {
        return PageTemplate::find($id);
    }

    public function create(array $data): PageTemplate
    {
        return PageTemplate::create($data);
    }

    public function update(PageTemplate $template, array $data): PageTemplate
    {
        $template->update($data);

        return $template->fresh();
    }

    public function delete(PageTemplate $template): bool
    {
        return (bool) $template->delete();
    }

    public function duplicate(PageTemplate $template): PageTemplate
    {
        $copy = $template->replicate(['name']);
        $copy->name = $template->name . ' (Copy)';
        $copy->save();

        return $copy;
    }
}

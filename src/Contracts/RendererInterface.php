<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Contracts;

use AbdurRahaman\PageBuilder\Models\Page;

interface RendererInterface
{
    /**
     * Render a full page from its stored JSON structure.
     */
    public function render(Page $page, bool $useCache = true): string;

    /**
     * Render a raw elements tree (used by templates / partials).
     */
    public function renderElements(array $elements, array $options = []): string;
}

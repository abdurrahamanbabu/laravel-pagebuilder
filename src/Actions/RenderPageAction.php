<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Actions;

use AbdurRahaman\PageBuilder\Contracts\RendererInterface;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Rendering\PageRenderer;

class RenderPageAction
{
    public function __construct(
        protected RendererInterface $renderer
    ) {}

    /**
     * Render page HTML (with cache).
     */
    public function execute(Page $page, bool $useCache = true): string
    {
        return $this->renderer->render($page, $useCache);
    }

    /**
     * Force re-render and store in DB + cache.
     */
    public function store(Page $page): string
    {
        if ($this->renderer instanceof PageRenderer) {
            return $this->renderer->renderAndStore($page);
        }

        $html = $this->renderer->render($page, false);
        $page->forceFill(['rendered_content' => $html])->saveQuietly();

        return $html;
    }

    /**
     * Invalidate rendered output.
     */
    public function invalidate(Page $page): void
    {
        if ($this->renderer instanceof PageRenderer) {
            $this->renderer->invalidate($page);

            return;
        }

        $page->forceFill(['rendered_content' => null])->saveQuietly();
    }
}

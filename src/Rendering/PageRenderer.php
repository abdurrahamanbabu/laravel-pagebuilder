<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Rendering;

use AbdurRahaman\PageBuilder\Contracts\RendererInterface;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Services\CacheService;

class PageRenderer implements RendererInterface
{
    public function __construct(
        protected CacheService $cache,
        protected WidgetRenderer $widgetRenderer
    ) {}

    public function render(Page $page, bool $useCache = true): string
    {
        if ($useCache) {
            $cached = $this->cache->get($page);
            if ($cached !== null && $cached !== '') {
                return $cached;
            }

            if (! empty($page->rendered_content)) {
                $this->cache->put($page, $page->rendered_content);

                return $page->rendered_content;
            }
        }

        $content = is_array($page->content) ? $page->content : [];
        $elements = $content['elements'] ?? [];

        if (! is_array($elements) || $elements === []) {
            return '<div class="pb-page-empty"><p>This page has no content yet.</p></div>';
        }

        $html = $this->renderElements($elements, [
            'device' => 'desktop',
            'escape' => true,
            'data'   => [
                'page_id'    => $page->id,
                'page_slug'  => $page->slug,
                'page_title' => $page->title,
            ],
        ]);

        $pageSettings = $content['settings'] ?? [];
        $customCss = trim((string) ($pageSettings['custom_css'] ?? ''));
        if ($customCss !== '') {
            $customCss = str_replace(['</style>', '</STYLE>'], '', $customCss);
            $html = '<style class="pb-page-css">' . $customCss . '</style>' . $html;
        }

        $html = '<div class="pb-page" data-page-id="' . e((string) $page->id) . '">' . $html . '</div>';

        if ($useCache) {
            $this->cache->put($page, $html);
        }

        return $html;
    }

    public function renderElements(array $elements, array $options = []): string
    {
        $context = new RenderContext(
            device: $options['device'] ?? 'desktop',
            escape: $options['escape'] ?? true,
            data: $options['data'] ?? [],
        );

        return $this->widgetRenderer->renderTree($elements, $context);
    }

    public function renderAndStore(Page $page): string
    {
        $html = $this->render($page, useCache: false);

        $page->forceFill(['rendered_content' => $html])->saveQuietly();
        $this->cache->put($page, $html);

        return $html;
    }

    public function invalidate(Page $page): void
    {
        $this->cache->forget($page);
        $page->forceFill(['rendered_content' => null])->saveQuietly();
    }
}

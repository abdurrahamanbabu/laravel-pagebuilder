<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class AccordionWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'accordion';
    }

    public function getTitle(): string
    {
        return 'Accordion';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'chevron-bar-expand';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'items' => [
                ['title' => 'Accordion Item 1', 'content' => 'Content for item 1'],
                ['title' => 'Accordion Item 2', 'content' => 'Content for item 2'],
            ],
            'open_first' => true,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'items',
                'label'   => 'Items (JSON array of {title, content})',
                'type'    => 'textarea',
                'default' => '',
            ],
            [
                'name'    => 'open_first',
                'label'   => 'Open first item',
                'type'    => 'toggle',
                'default' => true,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.items'      => ['nullable'],
            'content.open_first' => ['nullable', 'boolean'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content   = $this->content($settings);
        $items     = $this->normalizeItems($content['items'] ?? []);
        $openFirst = ! empty($content['open_first']);

        $html = '';
        foreach ($items as $i => $item) {
            $open  = ($openFirst && $i === 0) ? ' open' : '';
            $title = $this->text($item['title'] ?? 'Item', $context);
            $body  = nl2br($this->text($item['content'] ?? '', $context));
            $html .= sprintf(
                '<details class="pb-accordion-item"%s><summary class="pb-accordion-title">%s</summary><div class="pb-accordion-body">%s</div></details>',
                $open,
                $title,
                $body
            );
        }

        return sprintf(
            '<div %s><div class="pb-accordion">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            $html
        );
    }

    protected function normalizeItems(mixed $items): array
    {
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            $items = is_array($decoded) ? $decoded : [];
        }
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_filter($items, fn ($i) => is_array($i)));
    }
}

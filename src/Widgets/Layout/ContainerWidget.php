<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Layout;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ContainerWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'container';
    }

    public function getTitle(): string
    {
        return 'Container';
    }

    public function getCategory(): string
    {
        return 'layout';
    }

    public function getIcon(): string
    {
        return 'bounding-box';
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'width'      => 'boxed',
            'max_width'  => 1200,
            'gap'        => 0,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'width',
                'label'   => 'Width',
                'type'    => 'select',
                'default' => 'boxed',
                'options' => [
                    ['value' => 'boxed', 'label' => 'Boxed'],
                    ['value' => 'full', 'label' => 'Full Width'],
                ],
            ],
            [
                'name'    => 'max_width',
                'label'   => 'Max Width',
                'type'    => 'number',
                'default' => 1200,
                'unit'    => 'px',
            ],
            [
                'name'    => 'gap',
                'label'   => 'Gap between children',
                'type'    => 'number',
                'default' => 0,
                'unit'    => 'px',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.width'     => ['nullable', 'in:boxed,full'],
            'content.max_width' => ['nullable', 'integer', 'min:320', 'max:2400'],
            'content.gap'       => ['nullable', 'integer', 'min:0', 'max:200'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content  = $this->content($settings);
        $width    = ($content['width'] ?? 'boxed') === 'full' ? 'full' : 'boxed';
        $maxWidth = max(320, min(2400, (int) ($content['max_width'] ?? 1200)));
        $gap      = max(0, min(200, (int) ($content['gap'] ?? 0)));

        $innerStyle = $width === 'boxed'
            ? sprintf('max-width:%dpx;margin-left:auto;margin-right:auto;width:100%%', $maxWidth)
            : 'width:100%';

        if ($gap > 0) {
            $innerStyle .= ';display:flex;flex-direction:column;gap:' . $gap . 'px';
        }

        $childrenHtml = implode('', $children);

        return sprintf(
            '<div %s><div class="pb-container pb-container-%s" style="%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($width),
            e($innerStyle),
            $childrenHtml
        );
    }
}

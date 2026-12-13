<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Layout;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class InnerContainerWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'inner-container';
    }

    public function getTitle(): string
    {
        return 'Inner Container';
    }

    public function getCategory(): string
    {
        return 'layout';
    }

    public function getIcon(): string
    {
        return 'box-seam';
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'width' => 'boxed',
            'gap'   => 16,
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
                'name'    => 'gap',
                'label'   => 'Gap',
                'type'    => 'number',
                'default' => 16,
                'unit'    => 'px',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.width' => ['nullable', 'in:boxed,full'],
            'content.gap'   => ['nullable', 'integer', 'min:0', 'max:200'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $gap     = max(0, min(200, (int) ($content['gap'] ?? 16)));

        $style = $gap > 0 ? 'display:flex;flex-direction:column;gap:' . $gap . 'px' : '';

        return sprintf(
            '<div %s><div class="pb-inner-container" style="%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($style),
            implode('', $children)
        );
    }
}

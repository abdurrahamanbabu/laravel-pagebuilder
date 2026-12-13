<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class DividerWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'divider';
    }

    public function getTitle(): string
    {
        return 'Divider';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'hr';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'style'  => 'solid',
            'weight' => 1,
            'width'  => 100,
            'color'  => '#e5e7eb',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'style',
                'label'   => 'Style',
                'type'    => 'select',
                'default' => 'solid',
                'options' => [
                    ['value' => 'solid', 'label' => 'Solid'],
                    ['value' => 'dashed', 'label' => 'Dashed'],
                    ['value' => 'dotted', 'label' => 'Dotted'],
                    ['value' => 'double', 'label' => 'Double'],
                ],
            ],
            [
                'name'    => 'weight',
                'label'   => 'Weight',
                'type'    => 'number',
                'default' => 1,
                'unit'    => 'px',
            ],
            [
                'name'    => 'width',
                'label'   => 'Width',
                'type'    => 'number',
                'default' => 100,
                'unit'    => '%',
            ],
            [
                'name'    => 'color',
                'label'   => 'Color',
                'type'    => 'color',
                'default' => '#e5e7eb',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.style'  => ['nullable', 'in:solid,dashed,dotted,double'],
            'content.weight' => ['nullable', 'integer', 'min:1', 'max:20'],
            'content.width'  => ['nullable', 'integer', 'min:1', 'max:100'],
            'content.color'  => ['nullable', 'string', 'max:30'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $style   = in_array($content['style'] ?? 'solid', ['solid', 'dashed', 'dotted', 'double'], true)
            ? $content['style']
            : 'solid';
        $weight  = max(1, min(20, (int) ($content['weight'] ?? 1)));
        $width   = max(1, min(100, (int) ($content['width'] ?? 100)));
        $color   = $this->sanitizeColor($content['color'] ?? '#e5e7eb') ?: '#e5e7eb';

        return sprintf(
            '<div %s><hr class="pb-divider" style="border:none;border-top:%dpx %s %s;width:%d%%;margin-left:auto;margin-right:auto"></div>',
            $this->wrapperAttributes($settings, $context),
            $weight,
            e($style),
            e($color),
            $width
        );
    }
}

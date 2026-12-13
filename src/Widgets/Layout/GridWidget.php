<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Layout;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class GridWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'grid';
    }

    public function getTitle(): string
    {
        return 'Grid';
    }

    public function getCategory(): string
    {
        return 'layout';
    }

    public function getIcon(): string
    {
        return 'grid-3x3';
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'columns' => 3,
            'gap'     => 20,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'columns',
                'label'   => 'Columns',
                'type'    => 'select',
                'default' => 3,
                'options' => [
                    ['value' => '1', 'label' => '1'],
                    ['value' => '2', 'label' => '2'],
                    ['value' => '3', 'label' => '3'],
                    ['value' => '4', 'label' => '4'],
                    ['value' => '6', 'label' => '6'],
                ],
            ],
            [
                'name'    => 'gap',
                'label'   => 'Gap',
                'type'    => 'number',
                'default' => 20,
                'unit'    => 'px',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.columns' => ['nullable', 'integer', 'in:1,2,3,4,6'],
            'content.gap'     => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $cols    = max(1, min(6, (int) ($content['columns'] ?? 3)));
        $gap     = max(0, min(100, (int) ($content['gap'] ?? 20)));

        $style = sprintf(
            'display:grid;grid-template-columns:repeat(%d,1fr);gap:%dpx',
            $cols,
            $gap
        );

        $items = '';
        foreach ($children as $child) {
            $items .= '<div class="pb-grid-item">' . $child . '</div>';
        }

        return sprintf(
            '<div %s><div class="pb-grid" style="%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($style),
            $items
        );
    }
}

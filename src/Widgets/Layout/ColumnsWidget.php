<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Layout;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ColumnsWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'columns';
    }

    public function getTitle(): string
    {
        return 'Columns';
    }

    public function getCategory(): string
    {
        return 'layout';
    }

    public function getIcon(): string
    {
        return 'layout-sidebar';
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'columns'       => 2,
            'gap'           => 24,
            'stack_tablet'  => true,
            'stack_mobile'  => true,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'columns',
                'label'   => 'Columns',
                'type'    => 'select',
                'default' => 2,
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
                'default' => 24,
                'unit'    => 'px',
            ],
            [
                'name'    => 'stack_tablet',
                'label'   => 'Stack on Tablet',
                'type'    => 'toggle',
                'default' => true,
            ],
            [
                'name'    => 'stack_mobile',
                'label'   => 'Stack on Mobile',
                'type'    => 'toggle',
                'default' => true,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.columns'      => ['nullable', 'integer', 'in:1,2,3,4,6'],
            'content.gap'          => ['nullable', 'integer', 'min:0', 'max:100'],
            'content.stack_tablet' => ['nullable', 'boolean'],
            'content.stack_mobile' => ['nullable', 'boolean'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $cols    = max(1, min(6, (int) ($content['columns'] ?? 2)));
        $gap     = max(0, min(100, (int) ($content['gap'] ?? 24)));

        $classes = ['pb-columns', 'pb-columns-' . $cols];
        if (! empty($content['stack_tablet'])) {
            $classes[] = 'pb-stack-tablet';
        }
        if (! empty($content['stack_mobile'])) {
            $classes[] = 'pb-stack-mobile';
        }

        // Distribute children across columns (round-robin for simple layout)
        $columnBuckets = array_fill(0, $cols, []);
        foreach ($children as $i => $childHtml) {
            $columnBuckets[$i % $cols][] = $childHtml;
        }

        $colsHtml = '';
        foreach ($columnBuckets as $bucket) {
            $colsHtml .= '<div class="pb-column">' . implode('', $bucket) . '</div>';
        }

        $style = sprintf(
            'display:flex;flex-wrap:wrap;gap:%dpx',
            $gap
        );

        // Each column equal width
        $colStyle = sprintf('flex:1 1 calc(%s%% - %dpx);min-width:0', number_format(100 / $cols, 2, '.', ''), $gap);

        $colsHtml = '';
        foreach ($columnBuckets as $bucket) {
            $colsHtml .= sprintf(
                '<div class="pb-column" style="%s">%s</div>',
                e($colStyle),
                implode('', $bucket)
            );
        }

        return sprintf(
            '<div %s><div class="%s" style="%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e(implode(' ', $classes)),
            e($style),
            $colsHtml
        );
    }
}

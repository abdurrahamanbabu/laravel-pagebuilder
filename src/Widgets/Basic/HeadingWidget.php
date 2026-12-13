<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class HeadingWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'heading';
    }

    public function getTitle(): string
    {
        return 'Heading';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'type-h1';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'title'     => 'Add Your Heading',
            'tag'       => 'h2',
            'alignment' => 'left',
            'link'      => '',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'title',
                'label'   => 'Title',
                'type'    => 'text',
                'default' => 'Add Your Heading',
            ],
            [
                'name'    => 'tag',
                'label'   => 'HTML Tag',
                'type'    => 'select',
                'default' => 'h2',
                'options' => [
                    ['value' => 'h1', 'label' => 'H1'],
                    ['value' => 'h2', 'label' => 'H2'],
                    ['value' => 'h3', 'label' => 'H3'],
                    ['value' => 'h4', 'label' => 'H4'],
                    ['value' => 'h5', 'label' => 'H5'],
                    ['value' => 'h6', 'label' => 'H6'],
                    ['value' => 'div', 'label' => 'div'],
                    ['value' => 'span', 'label' => 'span'],
                    ['value' => 'p', 'label' => 'p'],
                ],
            ],
            [
                'name'    => 'alignment',
                'label'   => 'Alignment',
                'type'    => 'select',
                'default' => 'left',
                'options' => [
                    ['value' => 'left', 'label' => 'Left'],
                    ['value' => 'center', 'label' => 'Center'],
                    ['value' => 'right', 'label' => 'Right'],
                ],
            ],
            [
                'name'    => 'link',
                'label'   => 'Link',
                'type'    => 'url',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.title'     => ['nullable', 'string', 'max:500'],
            'content.tag'       => ['nullable', 'in:h1,h2,h3,h4,h5,h6,div,span,p'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
            'content.link'      => ['nullable', 'string', 'max:500'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $tag     = in_array($content['tag'] ?? 'h2', ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p'], true)
            ? $content['tag']
            : 'h2';
        $title   = $this->text($content['title'] ?? '', $context);
        $align   = in_array($content['alignment'] ?? 'left', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'left';
        $link    = $this->sanitizeUrl($content['link'] ?? null);

        $attrs = $this->wrapperAttributes($settings, $context);
        // Merge alignment into style via extra class or inline
        $inner = $title;
        if ($link !== '') {
            $inner = '<a href="' . e($link) . '">' . $inner . '</a>';
        }

        return sprintf(
            '<div %s><%s class="pb-heading" style="text-align:%s">%s</%s></div>',
            $attrs,
            $tag,
            e($align),
            $inner,
            $tag
        );
    }
}

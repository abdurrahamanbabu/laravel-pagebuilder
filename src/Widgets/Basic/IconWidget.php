<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class IconWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'icon';
    }

    public function getTitle(): string
    {
        return 'Icon';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'star';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'icon'  => '★',
            'size'  => 32,
            'link'  => '',
            'alignment' => 'center',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'icon',
                'label'   => 'Icon (emoji or text)',
                'type'    => 'text',
                'default' => '★',
            ],
            [
                'name'    => 'size',
                'label'   => 'Size',
                'type'    => 'number',
                'default' => 32,
                'unit'    => 'px',
            ],
            [
                'name'    => 'link',
                'label'   => 'Link',
                'type'    => 'url',
                'default' => '',
            ],
            [
                'name'    => 'alignment',
                'label'   => 'Alignment',
                'type'    => 'select',
                'default' => 'center',
                'options' => [
                    ['value' => 'left', 'label' => 'Left'],
                    ['value' => 'center', 'label' => 'Center'],
                    ['value' => 'right', 'label' => 'Right'],
                ],
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.icon'      => ['nullable', 'string', 'max:50'],
            'content.size'      => ['nullable', 'integer', 'min:8', 'max:200'],
            'content.link'      => ['nullable', 'string', 'max:1000'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $icon    = $this->text($content['icon'] ?? '★', $context);
        $size    = max(8, min(200, (int) ($content['size'] ?? 32)));
        $link    = $this->sanitizeUrl($content['link'] ?? null);
        $align   = in_array($content['alignment'] ?? 'center', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'center';

        $inner = sprintf('<span class="pb-icon" style="font-size:%dpx;line-height:1">%s</span>', $size, $icon);
        if ($link !== '') {
            $inner = '<a href="' . e($link) . '">' . $inner . '</a>';
        }

        return sprintf(
            '<div %s><div class="pb-icon-wrap" style="text-align:%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($align),
            $inner
        );
    }
}

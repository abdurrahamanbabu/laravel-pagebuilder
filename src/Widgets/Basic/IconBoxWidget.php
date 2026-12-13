<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class IconBoxWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'icon-box';
    }

    public function getTitle(): string
    {
        return 'Icon Box';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'box';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'icon'      => '★',
            'title'     => 'Title',
            'text'      => 'Description goes here.',
            'link'      => '',
            'alignment' => 'center',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'icon',
                'label'   => 'Icon',
                'type'    => 'text',
                'default' => '★',
            ],
            [
                'name'    => 'title',
                'label'   => 'Title',
                'type'    => 'text',
                'default' => 'Title',
            ],
            [
                'name'    => 'text',
                'label'   => 'Description',
                'type'    => 'textarea',
                'default' => 'Description goes here.',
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
            'content.title'     => ['nullable', 'string', 'max:255'],
            'content.text'      => ['nullable', 'string', 'max:2000'],
            'content.link'      => ['nullable', 'string', 'max:1000'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $icon    = $this->text($content['icon'] ?? '★', $context);
        $title   = $this->text($content['title'] ?? '', $context);
        $text    = $this->text($content['text'] ?? '', $context);
        $link    = $this->sanitizeUrl($content['link'] ?? null);
        $align   = in_array($content['alignment'] ?? 'center', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'center';

        $body = sprintf(
            '<div class="pb-icon-box-icon" style="font-size:32px;line-height:1">%s</div><h3 class="pb-icon-box-title">%s</h3><div class="pb-icon-box-text">%s</div>',
            $icon,
            $title,
            nl2br($text)
        );

        if ($link !== '') {
            $body = '<a href="' . e($link) . '" class="pb-icon-box-link">' . $body . '</a>';
        }

        return sprintf(
            '<div %s><div class="pb-icon-box" style="text-align:%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($align),
            $body
        );
    }
}

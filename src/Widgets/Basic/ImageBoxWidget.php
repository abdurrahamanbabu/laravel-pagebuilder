<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ImageBoxWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'image-box';
    }

    public function getTitle(): string
    {
        return 'Image Box';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'card-image';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'image'     => '',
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
                'name'    => 'image',
                'label'   => 'Image URL',
                'type'    => 'url',
                'default' => '',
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
            'content.image'     => ['nullable', 'string', 'max:1000'],
            'content.title'     => ['nullable', 'string', 'max:255'],
            'content.text'      => ['nullable', 'string', 'max:2000'],
            'content.link'      => ['nullable', 'string', 'max:1000'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $image   = $this->sanitizeUrl($content['image'] ?? null);
        $title   = $this->text($content['title'] ?? '', $context);
        $text    = $this->text($content['text'] ?? '', $context);
        $link    = $this->sanitizeUrl($content['link'] ?? null);
        $align   = in_array($content['alignment'] ?? 'center', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'center';

        $imgHtml = $image !== ''
            ? '<img src="' . e($image) . '" alt="' . $title . '" style="max-width:100%;height:auto" loading="lazy">'
            : '<div class="pb-image-placeholder">Image</div>';

        $body = sprintf(
            '<div class="pb-image-box-image">%s</div><h3 class="pb-image-box-title">%s</h3><div class="pb-image-box-text">%s</div>',
            $imgHtml,
            $title,
            nl2br($text)
        );

        if ($link !== '') {
            $body = '<a href="' . e($link) . '" class="pb-image-box-link">' . $body . '</a>';
        }

        return sprintf(
            '<div %s><div class="pb-image-box" style="text-align:%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($align),
            $body
        );
    }
}

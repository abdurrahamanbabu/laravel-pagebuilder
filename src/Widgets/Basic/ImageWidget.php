<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ImageWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'image';
    }

    public function getTitle(): string
    {
        return 'Image';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'image';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'src'     => '',
            'alt'     => '',
            'caption' => '',
            'link'    => '',
            'width'   => '',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'src',
                'label'   => 'Image URL',
                'type'    => 'url',
                'default' => '',
            ],
            [
                'name'    => 'alt',
                'label'   => 'Alt Text',
                'type'    => 'text',
                'default' => '',
            ],
            [
                'name'    => 'caption',
                'label'   => 'Caption',
                'type'    => 'text',
                'default' => '',
            ],
            [
                'name'    => 'link',
                'label'   => 'Link',
                'type'    => 'url',
                'default' => '',
            ],
            [
                'name'    => 'width',
                'label'   => 'Width (px or %)',
                'type'    => 'text',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.src'     => ['nullable', 'string', 'max:1000'],
            'content.alt'     => ['nullable', 'string', 'max:255'],
            'content.caption' => ['nullable', 'string', 'max:500'],
            'content.link'    => ['nullable', 'string', 'max:1000'],
            'content.width'   => ['nullable', 'string', 'max:20'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $src     = $this->sanitizeUrl($content['src'] ?? null);
        $alt     = $this->text($content['alt'] ?? '', $context);
        $caption = $this->text($content['caption'] ?? '', $context);
        $link    = $this->sanitizeUrl($content['link'] ?? null);
        $width   = $content['width'] ?? '';

        $imgStyle = '';
        if ($width !== '' && preg_match('/^\d+(%|px)?$/', $width)) {
            $imgStyle = ' style="width:' . e($width) . (str_ends_with($width, '%') || str_ends_with($width, 'px') ? '' : 'px') . ';max-width:100%;height:auto"';
        } else {
            $imgStyle = ' style="max-width:100%;height:auto"';
        }

        if ($src === '') {
            $img = '<div class="pb-image-placeholder">No image selected</div>';
        } else {
            $img = '<img src="' . e($src) . '" alt="' . $alt . '"' . $imgStyle . ' loading="lazy">';
            if ($link !== '') {
                $img = '<a href="' . e($link) . '">' . $img . '</a>';
            }
        }

        $captionHtml = $caption !== '' ? '<figcaption class="pb-image-caption">' . $caption . '</figcaption>' : '';

        return sprintf(
            '<div %s><figure class="pb-image">%s%s</figure></div>',
            $this->wrapperAttributes($settings, $context),
            $img,
            $captionHtml
        );
    }
}

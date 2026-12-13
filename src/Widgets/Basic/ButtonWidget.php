<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ButtonWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'button';
    }

    public function getTitle(): string
    {
        return 'Button';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'hand-index';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'label'     => 'Click Here',
            'link'      => '#',
            'target'    => '_self',
            'alignment' => 'left',
            'size'      => 'md',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'label',
                'label'   => 'Label',
                'type'    => 'text',
                'default' => 'Click Here',
            ],
            [
                'name'    => 'link',
                'label'   => 'Link',
                'type'    => 'url',
                'default' => '#',
            ],
            [
                'name'    => 'target',
                'label'   => 'Open in',
                'type'    => 'select',
                'default' => '_self',
                'options' => [
                    ['value' => '_self', 'label' => 'Same window'],
                    ['value' => '_blank', 'label' => 'New tab'],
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
                'name'    => 'size',
                'label'   => 'Size',
                'type'    => 'select',
                'default' => 'md',
                'options' => [
                    ['value' => 'sm', 'label' => 'Small'],
                    ['value' => 'md', 'label' => 'Medium'],
                    ['value' => 'lg', 'label' => 'Large'],
                ],
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.label'     => ['nullable', 'string', 'max:255'],
            'content.link'      => ['nullable', 'string', 'max:1000'],
            'content.target'    => ['nullable', 'in:_self,_blank'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
            'content.size'      => ['nullable', 'in:sm,md,lg'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $label   = $this->text($content['label'] ?? 'Button', $context);
        $link    = $this->sanitizeUrl($content['link'] ?? '#') ?: '#';
        $target  = ($content['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
        $align   = in_array($content['alignment'] ?? 'left', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'left';
        $size    = in_array($content['size'] ?? 'md', ['sm', 'md', 'lg'], true)
            ? $content['size']
            : 'md';

        $rel = $target === '_blank' ? ' rel="noopener noreferrer"' : '';

        return sprintf(
            '<div %s><div class="pb-button" style="text-align:%s"><a class="pb-btn pb-btn-%s" href="%s" target="%s"%s>%s</a></div></div>',
            $this->wrapperAttributes($settings, $context),
            e($align),
            e($size),
            e($link),
            e($target),
            $rel,
            $label
        );
    }
}

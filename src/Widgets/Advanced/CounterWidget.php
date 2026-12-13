<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class CounterWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'counter';
    }

    public function getTitle(): string
    {
        return 'Counter';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return '123';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'number'    => 100,
            'prefix'    => '',
            'suffix'    => '',
            'title'     => 'Counter',
            'alignment' => 'center',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'number',
                'label'   => 'Number',
                'type'    => 'number',
                'default' => 100,
            ],
            [
                'name'    => 'prefix',
                'label'   => 'Prefix',
                'type'    => 'text',
                'default' => '',
            ],
            [
                'name'    => 'suffix',
                'label'   => 'Suffix',
                'type'    => 'text',
                'default' => '',
            ],
            [
                'name'    => 'title',
                'label'   => 'Title',
                'type'    => 'text',
                'default' => 'Counter',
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
            'content.number'    => ['nullable', 'numeric'],
            'content.prefix'    => ['nullable', 'string', 'max:20'],
            'content.suffix'    => ['nullable', 'string', 'max:20'],
            'content.title'     => ['nullable', 'string', 'max:255'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $number  = $content['number'] ?? 0;
        $prefix  = $this->text($content['prefix'] ?? '', $context);
        $suffix  = $this->text($content['suffix'] ?? '', $context);
        $title   = $this->text($content['title'] ?? '', $context);
        $align   = in_array($content['alignment'] ?? 'center', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'center';

        return sprintf(
            '<div %s><div class="pb-counter" style="text-align:%s"><div class="pb-counter-number">%s<span data-count="%s">%s</span>%s</div>%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($align),
            $prefix,
            e((string) $number),
            e((string) $number),
            $suffix,
            $title !== '' ? '<div class="pb-counter-title">' . $title . '</div>' : ''
        );
    }
}

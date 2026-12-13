<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Layout;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class SectionWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'section';
    }

    public function getTitle(): string
    {
        return 'Section';
    }

    public function getCategory(): string
    {
        return 'layout';
    }

    public function getIcon(): string
    {
        return 'layout-three-columns';
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'width'            => 'full',
            'content_width'    => 'boxed',
            'content_max_width'=> 1200,
            'min_height'       => 0,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'width',
                'label'   => 'Section Width',
                'type'    => 'select',
                'default' => 'full',
                'options' => [
                    ['value' => 'full', 'label' => 'Full Width'],
                    ['value' => 'boxed', 'label' => 'Boxed'],
                ],
            ],
            [
                'name'    => 'content_width',
                'label'   => 'Content Width',
                'type'    => 'select',
                'default' => 'boxed',
                'options' => [
                    ['value' => 'boxed', 'label' => 'Boxed'],
                    ['value' => 'full', 'label' => 'Full Width'],
                ],
            ],
            [
                'name'    => 'content_max_width',
                'label'   => 'Content Max Width',
                'type'    => 'number',
                'default' => 1200,
                'unit'    => 'px',
            ],
            [
                'name'    => 'min_height',
                'label'   => 'Min Height',
                'type'    => 'number',
                'default' => 0,
                'unit'    => 'px',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.width'             => ['nullable', 'in:full,boxed'],
            'content.content_width'     => ['nullable', 'in:full,boxed'],
            'content.content_max_width' => ['nullable', 'integer', 'min:320', 'max:2400'],
            'content.min_height'        => ['nullable', 'integer', 'min:0', 'max:2000'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content    = $this->content($settings);
        $secWidth   = ($content['width'] ?? 'full') === 'boxed' ? 'boxed' : 'full';
        $contWidth  = ($content['content_width'] ?? 'boxed') === 'full' ? 'full' : 'boxed';
        $maxWidth   = max(320, min(2400, (int) ($content['content_max_width'] ?? 1200)));
        $minHeight  = max(0, min(2000, (int) ($content['min_height'] ?? 0)));

        $sectionStyle = $minHeight > 0 ? 'min-height:' . $minHeight . 'px;' : '';
        if ($secWidth === 'boxed') {
            $sectionStyle .= sprintf('max-width:%dpx;margin-left:auto;margin-right:auto;', $maxWidth);
        }

        $innerStyle = $contWidth === 'boxed'
            ? sprintf('max-width:%dpx;margin-left:auto;margin-right:auto;width:100%%', $maxWidth)
            : 'width:100%';

        return sprintf(
            '<section %s style="%s"><div class="pb-section-inner" style="%s">%s</div></section>',
            $this->wrapperAttributes($settings, $context, 'pb-section'),
            e($sectionStyle),
            e($innerStyle),
            implode('', $children)
        );
    }
}

<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class SpacerWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'spacer';
    }

    public function getTitle(): string
    {
        return 'Spacer';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'distribute-vertical';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'height' => 40,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'height',
                'label'   => 'Height',
                'type'    => 'number',
                'default' => 40,
                'unit'    => 'px',
            ],
        ];
    }

    public function getStyleControls(): array
    {
        // Spacer only needs height from content; keep minimal style
        return [
            [
                'name'    => 'background_color',
                'label'   => 'Background',
                'type'    => 'color',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.height' => ['nullable', 'integer', 'min:0', 'max:2000'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $height  = max(0, min(2000, (int) ($content['height'] ?? 40)));

        return sprintf(
            '<div %s><div class="pb-spacer" style="height:%dpx" aria-hidden="true"></div></div>',
            $this->wrapperAttributes($settings, $context),
            $height
        );
    }
}

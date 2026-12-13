<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ProgressBarWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'progress-bar';
    }

    public function getTitle(): string
    {
        return 'Progress Bar';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'bar-chart';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'title'   => 'Skill',
            'percent' => 75,
            'color'   => '#5b4cdb',
            'show_percent' => true,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'title',
                'label'   => 'Title',
                'type'    => 'text',
                'default' => 'Skill',
            ],
            [
                'name'    => 'percent',
                'label'   => 'Percent',
                'type'    => 'number',
                'default' => 75,
            ],
            [
                'name'    => 'color',
                'label'   => 'Bar Color',
                'type'    => 'color',
                'default' => '#5b4cdb',
            ],
            [
                'name'    => 'show_percent',
                'label'   => 'Show percent',
                'type'    => 'toggle',
                'default' => true,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.title'        => ['nullable', 'string', 'max:255'],
            'content.percent'      => ['nullable', 'numeric', 'min:0', 'max:100'],
            'content.color'        => ['nullable', 'string', 'max:30'],
            'content.show_percent' => ['nullable', 'boolean'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $title   = $this->text($content['title'] ?? '', $context);
        $percent = max(0, min(100, (float) ($content['percent'] ?? 0)));
        $color   = $this->sanitizeColor($content['color'] ?? '#5b4cdb') ?: '#5b4cdb';
        $show    = ! empty($content['show_percent']);

        $label = $title;
        if ($show) {
            $label .= ($label !== '' ? ' ' : '') . '<span class="pb-progress-percent">' . e((string) $percent) . '%</span>';
        }

        return sprintf(
            '<div %s><div class="pb-progress"><div class="pb-progress-label">%s</div><div class="pb-progress-track" style="background:#e5e7eb;border-radius:4px;height:10px;overflow:hidden"><div class="pb-progress-bar" style="width:%s%%;background:%s;height:100%%;border-radius:4px"></div></div></div></div>',
            $this->wrapperAttributes($settings, $context),
            $label,
            e((string) $percent),
            e($color)
        );
    }
}

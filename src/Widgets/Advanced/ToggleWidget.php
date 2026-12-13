<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class ToggleWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'toggle';
    }

    public function getTitle(): string
    {
        return 'Toggle';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'toggle-on';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'title'   => 'Toggle Title',
            'content' => 'Hidden content goes here.',
            'open'    => false,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'title',
                'label'   => 'Title',
                'type'    => 'text',
                'default' => 'Toggle Title',
            ],
            [
                'name'    => 'content',
                'label'   => 'Content',
                'type'    => 'textarea',
                'default' => '',
            ],
            [
                'name'    => 'open',
                'label'   => 'Open by default',
                'type'    => 'toggle',
                'default' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.title'   => ['nullable', 'string', 'max:255'],
            'content.content' => ['nullable', 'string', 'max:10000'],
            'content.open'    => ['nullable', 'boolean'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $title   = $this->text($content['title'] ?? 'Toggle', $context);
        $body    = nl2br($this->text($content['content'] ?? '', $context));
        $open    = ! empty($content['open']) ? ' open' : '';

        return sprintf(
            '<div %s><details class="pb-toggle"%s><summary class="pb-toggle-title">%s</summary><div class="pb-toggle-body">%s</div></details></div>',
            $this->wrapperAttributes($settings, $context),
            $open,
            $title,
            $body
        );
    }
}

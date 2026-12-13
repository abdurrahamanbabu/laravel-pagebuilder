<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class TabsWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'tabs';
    }

    public function getTitle(): string
    {
        return 'Tabs';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'segmented-nav';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'tabs' => [
                ['title' => 'Tab 1', 'content' => 'Content for tab 1'],
                ['title' => 'Tab 2', 'content' => 'Content for tab 2'],
            ],
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'tabs',
                'label'   => 'Tabs (JSON array of {title, content})',
                'type'    => 'textarea',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.tabs' => ['nullable'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $tabs    = $this->normalizeItems($content['tabs'] ?? []);
        $id      = 'pb-tabs-' . substr(md5(serialize($tabs)), 0, 8);

        $nav  = '';
        $body = '';
        foreach ($tabs as $i => $tab) {
            $active = $i === 0 ? ' is-active' : '';
            $title  = $this->text($tab['title'] ?? 'Tab', $context);
            $text   = nl2br($this->text($tab['content'] ?? '', $context));
            $nav   .= sprintf(
                '<button type="button" class="pb-tab-btn%s" data-tab="%s-%d">%s</button>',
                $active,
                e($id),
                $i,
                $title
            );
            $body .= sprintf(
                '<div class="pb-tab-panel%s" data-panel="%s-%d">%s</div>',
                $active,
                e($id),
                $i,
                $text
            );
        }

        // Minimal inline JS for tab switching (no external dependency)
        $script = sprintf(
            '<script>(function(){var r=document.getElementById("%s");if(!r)return;r.querySelectorAll(".pb-tab-btn").forEach(function(b){b.addEventListener("click",function(){r.querySelectorAll(".pb-tab-btn,.pb-tab-panel").forEach(function(el){el.classList.remove("is-active")});b.classList.add("is-active");var p=r.querySelector("[data-panel=\\""+b.getAttribute("data-tab")+"\\"]");if(p)p.classList.add("is-active")})})})();</script>',
            e($id)
        );

        return sprintf(
            '<div %s><div class="pb-tabs" id="%s"><div class="pb-tabs-nav">%s</div><div class="pb-tabs-body">%s</div></div>%s</div>',
            $this->wrapperAttributes($settings, $context),
            e($id),
            $nav,
            $body,
            $script
        );
    }

    protected function normalizeItems(mixed $items): array
    {
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            $items = is_array($decoded) ? $decoded : [];
        }
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_filter($items, fn ($i) => is_array($i)));
    }
}

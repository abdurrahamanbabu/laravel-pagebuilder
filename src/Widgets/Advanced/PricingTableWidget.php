<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class PricingTableWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'pricing-table';
    }

    public function getTitle(): string
    {
        return 'Pricing Table';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'currency-dollar';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'plans' => [
                [
                    'name'     => 'Basic',
                    'price'    => '$9',
                    'period'   => '/mo',
                    'features' => ['Feature 1', 'Feature 2'],
                    'button'   => 'Get Started',
                    'link'     => '#',
                    'featured' => false,
                ],
            ],
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'plans',
                'label'   => 'Plans (JSON array)',
                'type'    => 'textarea',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.plans' => ['nullable'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $plans   = $this->normalizeItems($content['plans'] ?? []);

        $html = '';
        foreach ($plans as $plan) {
            $name     = $this->text($plan['name'] ?? 'Plan', $context);
            $price    = $this->text($plan['price'] ?? '', $context);
            $period   = $this->text($plan['period'] ?? '', $context);
            $button   = $this->text($plan['button'] ?? 'Select', $context);
            $link     = $this->sanitizeUrl($plan['link'] ?? '#') ?: '#';
            $featured = ! empty($plan['featured']) ? ' is-featured' : '';
            $features = $plan['features'] ?? [];
            if (is_string($features)) {
                $features = array_filter(array_map('trim', explode("\n", $features)));
            }

            $featHtml = '';
            foreach ((array) $features as $f) {
                $featHtml .= '<li>' . $this->text($f, $context) . '</li>';
            }

            $html .= sprintf(
                '<div class="pb-pricing-plan%s"><h3 class="pb-pricing-name">%s</h3><div class="pb-pricing-price">%s<span>%s</span></div><ul class="pb-pricing-features">%s</ul><a class="pb-btn pb-btn-md" href="%s">%s</a></div>',
                $featured,
                $name,
                $price,
                $period,
                $featHtml,
                e($link),
                $button
            );
        }

        return sprintf(
            '<div %s><div class="pb-pricing-table" style="display:flex;flex-wrap:wrap;gap:24px;justify-content:center">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            $html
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

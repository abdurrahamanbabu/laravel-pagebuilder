<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class SocialIconsWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'social-icons';
    }

    public function getTitle(): string
    {
        return 'Social Icons';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'share';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'networks'  => [
                ['network' => 'facebook', 'url' => 'https://facebook.com'],
                ['network' => 'twitter', 'url' => 'https://twitter.com'],
                ['network' => 'linkedin', 'url' => 'https://linkedin.com'],
            ],
            'alignment' => 'center',
            'size'      => 24,
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'networks',
                'label'   => 'Networks (JSON array of {network, url})',
                'type'    => 'textarea',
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
            [
                'name'    => 'size',
                'label'   => 'Icon Size',
                'type'    => 'number',
                'default' => 24,
                'unit'    => 'px',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.networks'  => ['nullable'],
            'content.alignment' => ['nullable', 'in:left,center,right'],
            'content.size'      => ['nullable', 'integer', 'min:12', 'max:64'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content  = $this->content($settings);
        $networks = $this->normalizeItems($content['networks'] ?? []);
        $align    = in_array($content['alignment'] ?? 'center', ['left', 'center', 'right'], true)
            ? $content['alignment']
            : 'center';
        $size     = max(12, min(64, (int) ($content['size'] ?? 24)));

        $labels = [
            'facebook'  => 'Facebook',
            'twitter'   => 'X / Twitter',
            'x'         => 'X',
            'linkedin'  => 'LinkedIn',
            'instagram' => 'Instagram',
            'youtube'   => 'YouTube',
            'github'    => 'GitHub',
            'email'     => 'Email',
        ];

        $html = '';
        foreach ($networks as $item) {
            $network = strtolower((string) ($item['network'] ?? ''));
            $url     = $this->sanitizeUrl($item['url'] ?? null);
            if ($url === '' || $network === '') {
                continue;
            }
            $label = $labels[$network] ?? ucfirst($network);
            $html .= sprintf(
                '<a class="pb-social-icon pb-social-%s" href="%s" target="_blank" rel="noopener noreferrer" title="%s" style="font-size:%dpx;margin:0 6px;text-decoration:none">%s</a>',
                e($network),
                e($url),
                e($label),
                $size,
                e($this->iconGlyph($network))
            );
        }

        return sprintf(
            '<div %s><div class="pb-social-icons" style="text-align:%s">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($align),
            $html
        );
    }

    protected function iconGlyph(string $network): string
    {
        return match ($network) {
            'facebook'  => 'f',
            'twitter', 'x' => '𝕏',
            'linkedin'  => 'in',
            'instagram' => 'ig',
            'youtube'   => '▶',
            'github'    => '⌘',
            'email'     => '✉',
            default     => '•',
        };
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

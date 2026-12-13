<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets;

use AbdurRahaman\PageBuilder\Contracts\WidgetInterface;
use AbdurRahaman\PageBuilder\Rendering\RenderContext;

abstract class AbstractWidget implements WidgetInterface
{
    abstract public function getName(): string;

    abstract public function getTitle(): string;

    abstract public function getCategory(): string;

    abstract public function getIcon(): string;

    abstract public function getDefaultSettings(): array;

    abstract public function getContentControls(): array;

    abstract public function render(array $settings, array $children, RenderContext $context): string;

    public function isContainer(): bool
    {
        return false;
    }

    public function rules(): array
    {
        return [];
    }

    /**
     * Shared style controls for most widgets.
     */
    public function getStyleControls(): array
    {
        return [
            [
                'name'    => 'text_color',
                'label'   => 'Text Color',
                'type'    => 'color',
                'default' => '',
            ],
            [
                'name'    => 'background_color',
                'label'   => 'Background',
                'type'    => 'color',
                'default' => '',
            ],
            [
                'name'    => 'font_size',
                'label'   => 'Font Size',
                'type'    => 'number',
                'default' => null,
                'unit'    => 'px',
            ],
            [
                'name'    => 'font_weight',
                'label'   => 'Font Weight',
                'type'    => 'select',
                'default' => '',
                'options' => [
                    ['value' => '', 'label' => 'Default'],
                    ['value' => '300', 'label' => 'Light'],
                    ['value' => '400', 'label' => 'Normal'],
                    ['value' => '600', 'label' => 'Semi Bold'],
                    ['value' => '700', 'label' => 'Bold'],
                ],
            ],
            [
                'name'    => 'text_align',
                'label'   => 'Alignment',
                'type'    => 'select',
                'default' => '',
                'options' => [
                    ['value' => '', 'label' => 'Default'],
                    ['value' => 'left', 'label' => 'Left'],
                    ['value' => 'center', 'label' => 'Center'],
                    ['value' => 'right', 'label' => 'Right'],
                ],
            ],
            [
                'name'    => 'padding',
                'label'   => 'Padding',
                'type'    => 'dimensions',
                'default' => ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0],
            ],
            [
                'name'    => 'margin',
                'label'   => 'Margin',
                'type'    => 'dimensions',
                'default' => ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0],
            ],
            [
                'name'    => 'border_radius',
                'label'   => 'Border Radius',
                'type'    => 'number',
                'default' => 0,
                'unit'    => 'px',
            ],
            [
                'name'    => 'opacity',
                'label'   => 'Opacity',
                'type'    => 'slider',
                'default' => 1,
                'min'     => 0,
                'max'     => 1,
                'step'    => 0.05,
            ],
        ];
    }

    /**
     * Shared advanced controls.
     */
    public function getAdvancedControls(): array
    {
        return [
            [
                'name'    => 'css_id',
                'label'   => 'CSS ID',
                'type'    => 'text',
                'default' => '',
            ],
            [
                'name'    => 'css_classes',
                'label'   => 'CSS Classes',
                'type'    => 'text',
                'default' => '',
            ],
            [
                'name'    => 'visibility_desktop',
                'label'   => 'Show on Desktop',
                'type'    => 'toggle',
                'default' => true,
            ],
            [
                'name'    => 'visibility_tablet',
                'label'   => 'Show on Tablet',
                'type'    => 'toggle',
                'default' => true,
            ],
            [
                'name'    => 'visibility_mobile',
                'label'   => 'Show on Mobile',
                'type'    => 'toggle',
                'default' => true,
            ],
            [
                'name'    => 'z_index',
                'label'   => 'Z-Index',
                'type'    => 'number',
                'default' => null,
            ],
        ];
    }

    /**
     * Standard empty settings shell used by all widgets.
     */
    protected function baseSettings(array $content = []): array
    {
        return [
            'content'  => $content,
            'style'    => [
                'desktop' => [],
                'tablet'  => [],
                'mobile'  => [],
            ],
            'advanced' => [
                'css_id'      => null,
                'css_classes' => [],
                'attributes'  => [],
                'visibility'  => [
                    'desktop' => true,
                    'tablet'  => true,
                    'mobile'  => true,
                ],
                'z_index'     => null,
            ],
        ];
    }

    /**
     * Resolve content/style/advanced from settings array.
     */
    protected function content(array $settings): array
    {
        return $settings['content'] ?? $settings;
    }

    protected function style(array $settings, string $device = 'desktop'): array
    {
        $style = $settings['style'] ?? [];

        return $style[$device] ?? ($style['desktop'] ?? []);
    }

    protected function advanced(array $settings): array
    {
        return $settings['advanced'] ?? [];
    }

    /**
     * Build opening wrapper attributes (id, class, style, data-*).
     */
    protected function wrapperAttributes(array $settings, RenderContext $context, string $baseClass = ''): string
    {
        $advanced = $this->advanced($settings);
        $style    = $this->style($settings, $context->device);

        $classes = ['pb-widget', 'pb-widget-' . $this->getName()];
        if ($baseClass !== '') {
            $classes[] = $baseClass;
        }
        if (! empty($advanced['css_classes'])) {
            $extra = is_array($advanced['css_classes'])
                ? $advanced['css_classes']
                : preg_split('/\s+/', (string) $advanced['css_classes'], -1, PREG_SPLIT_NO_EMPTY);
            $classes = array_merge($classes, $extra ?: []);
        }

        // Visibility classes
        $visibility = $advanced['visibility'] ?? [];
        if (isset($visibility['desktop']) && ! $visibility['desktop']) {
            $classes[] = 'pb-hide-desktop';
        }
        if (isset($visibility['tablet']) && ! $visibility['tablet']) {
            $classes[] = 'pb-hide-tablet';
        }
        if (isset($visibility['mobile']) && ! $visibility['mobile']) {
            $classes[] = 'pb-hide-mobile';
        }

        $attrs = [
            'class' => implode(' ', array_unique(array_filter($classes))),
        ];

        if (! empty($advanced['css_id'])) {
            $attrs['id'] = $this->sanitizeId((string) $advanced['css_id']);
        }

        $inline = $this->buildInlineStyle($style, $advanced);
        if ($inline !== '') {
            $attrs['style'] = $inline;
        }

        return $this->htmlAttributes($attrs);
    }

    protected function buildInlineStyle(array $style, array $advanced = []): string
    {
        $parts = [];

        if (! empty($style['text_color'])) {
            $parts[] = 'color:' . $this->sanitizeColor($style['text_color']);
        }
        if (! empty($style['background_color'])) {
            $parts[] = 'background-color:' . $this->sanitizeColor($style['background_color']);
        }
        if (isset($style['font_size']) && $style['font_size'] !== '' && $style['font_size'] !== null) {
            $parts[] = 'font-size:' . (int) $style['font_size'] . 'px';
        }
        if (! empty($style['font_weight'])) {
            $parts[] = 'font-weight:' . (int) $style['font_weight'];
        }
        if (! empty($style['text_align'])) {
            $align = in_array($style['text_align'], ['left', 'center', 'right', 'justify'], true)
                ? $style['text_align']
                : 'left';
            $parts[] = 'text-align:' . $align;
        }
        if (isset($style['opacity']) && $style['opacity'] !== '' && $style['opacity'] !== null) {
            $parts[] = 'opacity:' . max(0, min(1, (float) $style['opacity']));
        }
        if (isset($style['border_radius']) && $style['border_radius'] !== '' && $style['border_radius'] !== null) {
            $parts[] = 'border-radius:' . (int) $style['border_radius'] . 'px';
        }
        if (! empty($style['padding']) && is_array($style['padding'])) {
            $p = $style['padding'];
            $parts[] = sprintf(
                'padding:%dpx %dpx %dpx %dpx',
                (int) ($p['top'] ?? 0),
                (int) ($p['right'] ?? 0),
                (int) ($p['bottom'] ?? 0),
                (int) ($p['left'] ?? 0)
            );
        }
        if (! empty($style['margin']) && is_array($style['margin'])) {
            $m = $style['margin'];
            $parts[] = sprintf(
                'margin:%dpx %dpx %dpx %dpx',
                (int) ($m['top'] ?? 0),
                (int) ($m['right'] ?? 0),
                (int) ($m['bottom'] ?? 0),
                (int) ($m['left'] ?? 0)
            );
        }
        if (isset($advanced['z_index']) && $advanced['z_index'] !== '' && $advanced['z_index'] !== null) {
            $parts[] = 'z-index:' . (int) $advanced['z_index'];
        }

        return implode(';', $parts);
    }

    protected function htmlAttributes(array $attrs): string
    {
        $out = [];
        foreach ($attrs as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $out[] = $key . '="' . e((string) $value) . '"';
        }

        return implode(' ', $out);
    }

    protected function sanitizeColor(string $color): string
    {
        $color = trim($color);
        if (preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/', $color)) {
            return $color;
        }
        if (preg_match('/^rgba?\([\d\s.,%]+\)$/', $color)) {
            return $color;
        }

        return '';
    }

    protected function sanitizeId(string $id): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_]/', '', $id) ?: '';
    }

    protected function sanitizeUrl(?string $url): string
    {
        if ($url === null || $url === '') {
            return '';
        }
        $url = trim($url);
        // Allow relative paths and safe schemes only
        if (preg_match('#^(https?:)?//#i', $url) || str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return $url;
        }
        if (preg_match('#^(mailto|tel):#i', $url)) {
            return $url;
        }

        return '';
    }

    /**
     * Escape text unless context says otherwise.
     */
    protected function text(mixed $value, RenderContext $context): string
    {
        $str = (string) ($value ?? '');

        return $context->escape ? e($str) : $str;
    }
}

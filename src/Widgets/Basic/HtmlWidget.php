<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Basic;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class HtmlWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'html';
    }

    public function getTitle(): string
    {
        return 'HTML';
    }

    public function getCategory(): string
    {
        return 'basic';
    }

    public function getIcon(): string
    {
        return 'code-slash';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'html' => '',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'html',
                'label'   => 'HTML Code',
                'type'    => 'textarea',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.html' => ['nullable', 'string', 'max:100000'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $html    = (string) ($content['html'] ?? '');

        // Sanitize: strip scripts and dangerous tags
        $html = $this->sanitizeHtml($html);

        return sprintf(
            '<div %s><div class="pb-html">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            $html
        );
    }

    /**
     * Basic HTML sanitization without external dependencies.
     * Removes script/style/iframe/object/embed and on* event handlers.
     */
    protected function sanitizeHtml(string $html): string
    {
        // Remove script, style, iframe, object, embed, form tags and their content
        $html = preg_replace('#<(script|style|iframe|object|embed|form)[^>]*>.*?</\1>#is', '', $html) ?? '';
        $html = preg_replace('#<(script|style|iframe|object|embed|form)[^>]*/?>#is', '', $html) ?? '';

        // Remove on* event attributes
        $html = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';

        // Remove javascript: urls
        $html = preg_replace('/\s+(href|src)\s*=\s*("|\')\s*javascript:[^"\']*\2/i', '', $html) ?? '';

        // Optionally restrict to allowed tags from config
        if (config('pagebuilder.security.html_purifier', true)) {
            $allowed = config('pagebuilder.security.allowed_html_tags', [
                'p', 'br', 'strong', 'em', 'u', 's', 'a', 'ul', 'ol', 'li',
                'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'code', 'pre',
                'img', 'figure', 'figcaption', 'span', 'div', 'table', 'thead',
                'tbody', 'tr', 'th', 'td',
            ]);
            $allowedList = implode('|', array_map('preg_quote', $allowed));
            // Strip tags not in allowlist (opening and closing)
            $html = preg_replace_callback(
                '/<\/?([a-zA-Z0-9]+)(\s[^>]*)?\/?>/i',
                function ($m) use ($allowed) {
                    $tag = strtolower($m[1]);
                    if (in_array($tag, $allowed, true)) {
                        return $m[0];
                    }

                    return '';
                },
                $html
            ) ?? '';
        }

        return $html;
    }
}

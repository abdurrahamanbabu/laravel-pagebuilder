<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Widgets\Advanced;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;

class TestimonialsWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'testimonials';
    }

    public function getTitle(): string
    {
        return 'Testimonials';
    }

    public function getCategory(): string
    {
        return 'advanced';
    }

    public function getIcon(): string
    {
        return 'chat-quote';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'items' => [
                [
                    'quote'  => 'This product changed the way we work.',
                    'name'   => 'Jane Doe',
                    'role'   => 'CEO, Example Co',
                    'avatar' => '',
                ],
            ],
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'items',
                'label'   => 'Items (JSON array of {quote, name, role, avatar})',
                'type'    => 'textarea',
                'default' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.items' => ['nullable'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $items   = $this->normalizeItems($content['items'] ?? []);

        $html = '';
        foreach ($items as $item) {
            $quote  = $this->text($item['quote'] ?? '', $context);
            $name   = $this->text($item['name'] ?? '', $context);
            $role   = $this->text($item['role'] ?? '', $context);
            $avatar = $this->sanitizeUrl($item['avatar'] ?? null);

            $avatarHtml = $avatar !== ''
                ? '<img src="' . e($avatar) . '" alt="' . $name . '" class="pb-testimonial-avatar" style="width:48px;height:48px;border-radius:50%;object-fit:cover">'
                : '';

            $html .= sprintf(
                '<blockquote class="pb-testimonial"><p class="pb-testimonial-quote">“%s”</p><footer class="pb-testimonial-meta">%s<strong>%s</strong>%s</footer></blockquote>',
                $quote,
                $avatarHtml,
                $name,
                $role !== '' ? '<span class="pb-testimonial-role"> — ' . $role . '</span>' : ''
            );
        }

        return sprintf(
            '<div %s><div class="pb-testimonials">%s</div></div>',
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

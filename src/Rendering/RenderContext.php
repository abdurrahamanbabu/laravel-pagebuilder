<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Rendering;

/**
 * Context object passed to every widget during rendering.
 * Will be expanded in Phase 4.
 */
class RenderContext
{
    public function __construct(
        public string $device = 'desktop',
        public bool $escape = true,
        public array $data = [],
    ) {}

    public function isDesktop(): bool
    {
        return $this->device === 'desktop';
    }

    public function isTablet(): bool
    {
        return $this->device === 'tablet';
    }

    public function isMobile(): bool
    {
        return $this->device === 'mobile';
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }
}

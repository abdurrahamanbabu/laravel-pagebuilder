<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Rendering;

use AbdurRahaman\PageBuilder\Exceptions\RenderingException;
use AbdurRahaman\PageBuilder\Services\WidgetManager;
use Illuminate\Support\Facades\Validator;

class WidgetRenderer
{
    protected int $depth = 0;

    public function __construct(
        protected WidgetManager $widgets,
        protected int $maxNesting = 20
    ) {
        $this->maxNesting = (int) config('pagebuilder.editor.max_nesting', $maxNesting);
    }

    /**
     * @param  array<int, array>  $elements
     */
    public function renderTree(array $elements, RenderContext $context): string
    {
        $this->depth = 0;
        $html = '';

        foreach ($elements as $element) {
            if (! is_array($element)) {
                continue;
            }
            $html .= $this->renderElement($element, $context);
        }

        return $html;
    }

    public function renderElement(array $element, RenderContext $context): string
    {
        if ($this->depth >= $this->maxNesting) {
            return '<!-- Max nesting depth reached -->';
        }

        $type = $element['type'] ?? null;
        if (! $type || ! is_string($type)) {
            return '';
        }

        $advanced = $element['settings']['advanced'] ?? [];
        $visibility = $advanced['visibility'] ?? [];
        $device = $context->device;
        if (isset($visibility[$device]) && $visibility[$device] === false) {
            return '';
        }

        $widget = $this->widgets->getWidget($type);
        if (! $widget) {
            return '<!-- Unknown widget: ' . e($type) . ' -->';
        }

        $settings = is_array($element['settings'] ?? null) ? $element['settings'] : [];
        $children = is_array($element['children'] ?? null) ? $element['children'] : [];

        $settings = $this->validateSettings($widget->rules(), $settings);

        $this->depth++;
        $childrenHtml = [];
        foreach ($children as $child) {
            if (is_array($child)) {
                $childrenHtml[] = $this->renderElement($child, $context);
            }
        }
        $this->depth--;

        try {
            return $widget->render($settings, $childrenHtml, $context);
        } catch (\Throwable $e) {
            if (config('app.debug')) {
                throw new RenderingException(
                    "Failed to render widget [{$type}]: " . $e->getMessage(),
                    previous: $e
                );
            }

            return '<!-- Render error: ' . e($type) . ' -->';
        }
    }

    protected function validateSettings(array $rules, array $settings): array
    {
        if (empty($rules)) {
            return $settings;
        }

        $data = $this->flattenSettings($settings);
        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return $settings;
        }

        return $settings;
    }

    protected function flattenSettings(array $settings, string $prefix = ''): array
    {
        $result = [];
        foreach ($settings as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : $prefix . '.' . $key;
            if (is_array($value) && $this->isAssoc($value)) {
                $result = array_merge($result, $this->flattenSettings($value, $fullKey));
            } else {
                $result[$fullKey] = $value;
            }
        }

        return $result;
    }

    protected function isAssoc(array $arr): bool
    {
        if ($arr === []) {
            return false;
        }

        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}

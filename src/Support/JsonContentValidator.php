<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Support;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Validates the top-level page content JSON structure before persistence.
 */
class JsonContentValidator
{
    public static function rules(): array
    {
        return [
            'version'  => ['required', 'string', 'max:20'],
            'meta'     => ['sometimes', 'array'],
            'settings' => ['sometimes', 'array'],
            'settings.custom_css' => ['nullable', 'string', 'max:50000'],
            'settings.custom_js'  => ['prohibited'], // never allow stored JS
            'elements' => ['present', 'array'],
            'elements.*.id'   => ['required', 'string', 'max:64'],
            'elements.*.type' => ['required', 'string', 'max:64'],
            'elements.*.settings' => ['sometimes', 'array'],
            'elements.*.children' => ['sometimes', 'array'],
        ];
    }

    /**
     * @throws ValidationException
     */
    public static function validate(array $content): array
    {
        $validator = Validator::make($content, self::rules());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Recursive depth check
        self::assertDepth($content['elements'] ?? [], 0, (int) config('pagebuilder.editor.max_nesting', 20));

        // Strip custom_js if present despite rules (defence in depth)
        if (isset($content['settings']['custom_js'])) {
            unset($content['settings']['custom_js']);
        }

        return $content;
    }

    protected static function assertDepth(array $elements, int $depth, int $max): void
    {
        if ($depth > $max) {
            throw ValidationException::withMessages([
                'elements' => ["Maximum nesting depth of {$max} exceeded."],
            ]);
        }

        foreach ($elements as $element) {
            if (! is_array($element)) {
                continue;
            }
            $children = $element['children'] ?? [];
            if (is_array($children) && $children !== []) {
                self::assertDepth($children, $depth + 1, $max);
            }
        }
    }
}

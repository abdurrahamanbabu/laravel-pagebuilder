<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Unit;

use AbdurRahaman\PageBuilder\Support\JsonContentValidator;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use Illuminate\Validation\ValidationException;

class JsonContentValidatorTest extends TestCase
{
    public function test_valid_content_passes(): void
    {
        $content = [
            'version' => '1.0.0',
            'elements' => [
                ['id' => 'a', 'type' => 'heading', 'settings' => [], 'children' => []],
            ],
        ];

        $result = JsonContentValidator::validate($content);
        $this->assertEquals('1.0.0', $result['version']);
    }

    public function test_custom_js_is_stripped(): void
    {
        $content = [
            'version' => '1.0.0',
            'settings' => ['custom_js' => 'alert(1)'],
            'elements' => [],
        ];

        // custom_js is prohibited - should throw
        $this->expectException(ValidationException::class);
        JsonContentValidator::validate($content);
    }

    public function test_max_depth_enforced(): void
    {
        $child = ['id' => 'x', 'type' => 'container', 'settings' => [], 'children' => []];
        // Build deep tree
        for ($i = 0; $i < 25; $i++) {
            $child = ['id' => 'n' . $i, 'type' => 'container', 'settings' => [], 'children' => [$child]];
        }

        $content = [
            'version' => '1.0.0',
            'elements' => [$child],
        ];

        $this->expectException(ValidationException::class);
        JsonContentValidator::validate($content);
    }
}

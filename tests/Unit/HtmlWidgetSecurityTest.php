<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Unit;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use AbdurRahaman\PageBuilder\Widgets\Basic\HtmlWidget;

class HtmlWidgetSecurityTest extends TestCase
{
    public function test_script_tags_are_stripped(): void
    {
        $widget = new HtmlWidget();
        $settings = $widget->getDefaultSettings();
        $settings['content']['html'] = '<p>Hello</p><script>alert(1)</script><img src=x onerror=alert(1)>';

        $html = $widget->render($settings, [], new RenderContext());

        $this->assertStringContainsString('<p>Hello</p>', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }

    public function test_javascript_urls_are_stripped(): void
    {
        $widget = new HtmlWidget();
        $settings = $widget->getDefaultSettings();
        $settings['content']['html'] = '<a href="javascript:alert(1)">Click</a>';

        $html = $widget->render($settings, [], new RenderContext());

        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_iframe_is_stripped(): void
    {
        $widget = new HtmlWidget();
        $settings = $widget->getDefaultSettings();
        $settings['content']['html'] = '<iframe src="https://evil.test"></iframe><p>OK</p>';

        $html = $widget->render($settings, [], new RenderContext());

        $this->assertStringNotContainsString('<iframe', $html);
        $this->assertStringContainsString('<p>OK</p>', $html);
    }
}

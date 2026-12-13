<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Unit;

use AbdurRahaman\PageBuilder\Services\WidgetManager;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use AbdurRahaman\PageBuilder\Widgets\Basic\HeadingWidget;
use AbdurRahaman\PageBuilder\Widgets\Layout\ContainerWidget;
use AbdurRahaman\PageBuilder\Rendering\RenderContext;

class WidgetManagerTest extends TestCase
{
    public function test_built_in_widgets_are_registered(): void
    {
        $manager = $this->app->make(WidgetManager::class);

        $this->assertTrue($manager->has('heading'));
        $this->assertTrue($manager->has('text-editor'));
        $this->assertTrue($manager->has('image'));
        $this->assertTrue($manager->has('button'));
        $this->assertTrue($manager->has('container'));
        $this->assertTrue($manager->has('section'));
        $this->assertTrue($manager->has('columns'));
        $this->assertTrue($manager->has('accordion'));
        $this->assertTrue($manager->has('contact-form'));
    }

    public function test_heading_widget_renders_safely(): void
    {
        $widget = new HeadingWidget();
        $settings = $widget->getDefaultSettings();
        $settings['content']['title'] = '<script>alert(1)</script>Hello';
        $settings['content']['tag'] = 'h1';

        $html = $widget->render($settings, [], new RenderContext());

        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('<h1', $html);
    }

    public function test_container_is_marked_as_container(): void
    {
        $widget = new ContainerWidget();
        $this->assertTrue($widget->isContainer());
    }

    public function test_heading_is_not_container(): void
    {
        $widget = new HeadingWidget();
        $this->assertFalse($widget->isContainer());
    }

    public function test_to_editor_array_structure(): void
    {
        $manager = $this->app->make(WidgetManager::class);
        $list = $manager->toEditorArray();

        $this->assertNotEmpty($list);
        $first = $list[0];
        $this->assertArrayHasKey('name', $first);
        $this->assertArrayHasKey('title', $first);
        $this->assertArrayHasKey('category', $first);
        $this->assertArrayHasKey('default_settings', $first);
        $this->assertArrayHasKey('content_controls', $first);
        $this->assertArrayHasKey('style_controls', $first);
        $this->assertArrayHasKey('advanced_controls', $first);
        $this->assertArrayHasKey('is_container', $first);
    }

    public function test_categories_exist(): void
    {
        $manager = $this->app->make(WidgetManager::class);
        $categories = $manager->getCategories();

        $this->assertContains('basic', $categories);
        $this->assertContains('layout', $categories);
        $this->assertContains('advanced', $categories);
    }
}

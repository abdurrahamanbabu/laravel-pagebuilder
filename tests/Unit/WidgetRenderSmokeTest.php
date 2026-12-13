<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Unit;

use AbdurRahaman\PageBuilder\Rendering\RenderContext;
use AbdurRahaman\PageBuilder\Services\WidgetManager;
use AbdurRahaman\PageBuilder\Tests\TestCase;

class WidgetRenderSmokeTest extends TestCase
{
    public function test_every_registered_widget_renders_without_exception(): void
    {
        /** @var WidgetManager $manager */
        $manager = $this->app->make(WidgetManager::class);
        $context = new RenderContext();

        $this->assertGreaterThan(20, $manager->getWidgets()->count());

        foreach ($manager->getWidgets() as $name => $widget) {
            $settings = $widget->getDefaultSettings();
            $html = $widget->render($settings, [], $context);
            $this->assertIsString($html, "Widget [{$name}] must return string");
            $this->assertStringContainsString('pb-widget', $html, "Widget [{$name}] should include pb-widget class");
        }
    }

    public function test_container_renders_children(): void
    {
        $manager = $this->app->make(WidgetManager::class);
        $container = $manager->getWidget('container');
        $this->assertNotNull($container);
        $this->assertTrue($container->isContainer());

        $html = $container->render(
            $container->getDefaultSettings(),
            ['<div class="child">Child</div>'],
            new RenderContext()
        );

        $this->assertStringContainsString('Child', $html);
        $this->assertStringContainsString('pb-container', $html);
    }
}

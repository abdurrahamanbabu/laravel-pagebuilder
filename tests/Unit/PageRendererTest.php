<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Unit;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Rendering\PageRenderer;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PageRendererTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_renders_heading_from_json(): void
    {
        $page = Page::create([
            'title'  => 'Test Page',
            'slug'   => 'test-page',
            'status' => 'published',
            'published_at' => now(),
            'content' => [
                'version'  => '1.0.0',
                'meta'     => [],
                'settings' => [],
                'elements' => [
                    [
                        'id'   => 'el_1',
                        'type' => 'heading',
                        'settings' => [
                            'content' => [
                                'title' => 'Hello World',
                                'tag'   => 'h1',
                                'alignment' => 'center',
                            ],
                            'style' => ['desktop' => [], 'tablet' => [], 'mobile' => []],
                            'advanced' => [],
                        ],
                        'children' => [],
                    ],
                ],
            ],
        ]);

        /** @var PageRenderer $renderer */
        $renderer = $this->app->make(PageRenderer::class);
        $html = $renderer->render($page, useCache: false);

        $this->assertStringContainsString('Hello World', $html);
        $this->assertStringContainsString('<h1', $html);
        $this->assertStringContainsString('pb-page', $html);
    }

    public function test_it_escapes_xss_in_heading(): void
    {
        $page = Page::create([
            'title' => 'XSS',
            'slug'  => 'xss',
            'status'=> 'draft',
            'content' => [
                'version' => '1.0.0',
                'elements' => [
                    [
                        'id' => 'el_x',
                        'type' => 'heading',
                        'settings' => [
                            'content' => [
                                'title' => '<script>alert(1)</script>',
                                'tag' => 'h2',
                            ],
                        ],
                        'children' => [],
                    ],
                ],
            ],
        ]);

        $renderer = $this->app->make(PageRenderer::class);
        $html = $renderer->render($page, false);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_it_renders_nested_container(): void
    {
        $page = Page::create([
            'title' => 'Nested',
            'slug'  => 'nested',
            'status'=> 'draft',
            'content' => [
                'version' => '1.0.0',
                'elements' => [
                    [
                        'id' => 'el_c',
                        'type' => 'container',
                        'settings' => [
                            'content' => ['width' => 'boxed'],
                        ],
                        'children' => [
                            [
                                'id' => 'el_h',
                                'type' => 'heading',
                                'settings' => [
                                    'content' => ['title' => 'Inside', 'tag' => 'h3'],
                                ],
                                'children' => [],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $renderer = $this->app->make(PageRenderer::class);
        $html = $renderer->render($page, false);

        $this->assertStringContainsString('pb-container', $html);
        $this->assertStringContainsString('Inside', $html);
    }

    public function test_render_and_store_persists_html(): void
    {
        $page = Page::create([
            'title' => 'Store',
            'slug'  => 'store',
            'status'=> 'draft',
            'content' => [
                'version' => '1.0.0',
                'elements' => [
                    [
                        'id' => 'el_1',
                        'type' => 'button',
                        'settings' => [
                            'content' => ['label' => 'Click Me', 'link' => '/go'],
                        ],
                        'children' => [],
                    ],
                ],
            ],
        ]);

        $renderer = $this->app->make(PageRenderer::class);
        $html = $renderer->renderAndStore($page);

        $this->assertStringContainsString('Click Me', $html);
        $this->assertNotNull($page->fresh()->rendered_content);
        $this->assertStringContainsString('Click Me', $page->fresh()->rendered_content);
    }

    public function test_empty_page_returns_placeholder(): void
    {
        $page = Page::create([
            'title' => 'Empty',
            'slug'  => 'empty',
            'status'=> 'draft',
            'content' => ['version' => '1.0.0', 'elements' => []],
        ]);

        $renderer = $this->app->make(PageRenderer::class);
        $html = $renderer->render($page, false);

        $this->assertStringContainsString('no content yet', strtolower($html));
    }
}

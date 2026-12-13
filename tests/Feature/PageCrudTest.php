<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Feature;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PageCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_a_page(): void
    {
        $page = Page::create([
            'title'  => 'Hello World',
            'slug'   => 'hello-world',
            'status' => 'draft',
        ]);

        $this->assertDatabaseHas('pagebuilder_pages', [
            'title'  => 'Hello World',
            'slug'   => 'hello-world',
            'status' => 'draft',
        ]);

        $this->assertIsArray($page->content);
        $this->assertArrayHasKey('elements', $page->content);
        $this->assertArrayHasKey('version', $page->content);
    }

    public function test_it_can_publish_a_page(): void
    {
        $page = Page::create([
            'title'  => 'Publish Me',
            'slug'   => 'publish-me',
            'status' => 'draft',
        ]);

        $page->publish();

        $this->assertTrue($page->fresh()->is_published);
        $this->assertNotNull($page->fresh()->published_at);
    }

    public function test_slug_is_auto_generated_from_title(): void
    {
        $page = Page::create([
            'title' => 'My Amazing Page',
        ]);

        $this->assertEquals('my-amazing-page', $page->slug);
    }

    public function test_published_scope_works(): void
    {
        Page::create(['title' => 'Draft', 'slug' => 'draft', 'status' => 'draft']);
        Page::create([
            'title'        => 'Live',
            'slug'         => 'live',
            'status'       => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->assertCount(1, Page::published()->get());
    }
}

<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Feature;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_sets_status_and_renders(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $page = Page::create([
            'title'  => 'To Publish',
            'slug'   => 'to-publish',
            'status' => 'draft',
            'content'=> [
                'version'  => '1.0.0',
                'elements' => [
                    [
                        'id' => 'el_1',
                        'type' => 'heading',
                        'settings' => [
                            'content' => ['title' => 'Live Title', 'tag' => 'h1'],
                        ],
                        'children' => [],
                    ],
                ],
            ],
        ]);

        $response = $this->post(route('pagebuilder.pages.publish', $page));
        $response->assertRedirect();

        $page->refresh();
        $this->assertEquals('published', $page->status);
        $this->assertNotNull($page->published_at);
        $this->assertNotNull($page->rendered_content);
        $this->assertStringContainsString('Live Title', $page->rendered_content);
    }

    public function test_unpublish_sets_draft(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $page = Page::create([
            'title' => 'Live',
            'slug'  => 'live-page',
            'status'=> 'published',
            'published_at' => now(),
        ]);

        $this->post(route('pagebuilder.pages.unpublish', $page))->assertRedirect();

        $page->refresh();
        $this->assertEquals('draft', $page->status);
        $this->assertNull($page->published_at);
    }
}

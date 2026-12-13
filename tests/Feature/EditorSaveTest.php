<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests\Feature;

use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditorSaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_save_content(): void
    {
        $page = Page::create([
            'title' => 'Locked',
            'slug'  => 'locked',
            'status'=> 'draft',
        ]);

        $response = $this->postJson(route('pagebuilder.pages.save-content', $page), [
            'content' => [
                'version'  => '1.0.0',
                'elements' => [],
            ],
        ]);

        // Without auth middleware user, authorize may 403 or redirect depending on setup
        $this->assertTrue(in_array($response->status(), [401, 403, 302, 422], true));
    }

    public function test_authenticated_user_can_save_content(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $page = Page::create([
            'title'  => 'Editable',
            'slug'   => 'editable',
            'status' => 'draft',
            'user_id'=> $user->id,
        ]);

        $payload = [
            'title'   => 'Editable Updated',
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
                                'title' => 'Saved Heading',
                                'tag'   => 'h2',
                            ],
                        ],
                        'children' => [],
                    ],
                ],
            ],
        ];

        $response = $this->postJson(route('pagebuilder.pages.save-content', $page), $payload);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $page->refresh();
        $this->assertEquals('Editable Updated', $page->title);
        $this->assertEquals('heading', $page->content['elements'][0]['type'] ?? null);
        $this->assertNotNull($page->rendered_content);
        $this->assertStringContainsString('Saved Heading', $page->rendered_content);
    }

    public function test_save_creates_revision(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $page = Page::create([
            'title'  => 'Rev',
            'slug'   => 'rev',
            'status' => 'draft',
            'content'=> [
                'version'  => '1.0.0',
                'elements' => [
                    ['id' => 'a', 'type' => 'spacer', 'settings' => ['content' => ['height' => 10]], 'children' => []],
                ],
            ],
        ]);

        $this->postJson(route('pagebuilder.pages.save-content', $page), [
            'content' => [
                'version'  => '1.0.0',
                'elements' => [
                    ['id' => 'b', 'type' => 'spacer', 'settings' => ['content' => ['height' => 20]], 'children' => []],
                ],
            ],
        ])->assertOk();

        $this->assertGreaterThanOrEqual(1, $page->revisions()->count());
    }
}

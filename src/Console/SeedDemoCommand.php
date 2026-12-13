<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Console;

use AbdurRahaman\PageBuilder\Actions\CreatePageAction;
use AbdurRahaman\PageBuilder\Actions\PublishPageAction;
use AbdurRahaman\PageBuilder\Models\Page;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SeedDemoCommand extends Command
{
    protected $signature = 'pagebuilder:seed-demo
                            {--publish : Publish the demo page}
                            {--force : Recreate if slug exists}';

    protected $description = 'Create a demo page with sample widgets';

    public function handle(CreatePageAction $create, PublishPageAction $publish): int
    {
        $slug = 'demo-page';

        if (Page::withTrashed()->where('slug', $slug)->exists()) {
            if (! $this->option('force')) {
                $this->warn('Demo page already exists. Use --force to recreate.');

                return self::SUCCESS;
            }
            Page::withTrashed()->where('slug', $slug)->forceDelete();
        }

        $content = [
            'version'  => '1.0.0',
            'meta'     => [
                'created_at'     => now()->toIso8601String(),
                'editor_version' => '1.0.0',
            ],
            'settings' => [],
            'elements' => [
                [
                    'id' => 'el_hero',
                    'type' => 'section',
                    'settings' => [
                        'content' => ['width' => 'full', 'content_width' => 'boxed', 'content_max_width' => 1100],
                        'style' => [
                            'desktop' => [
                                'padding' => ['top' => 60, 'right' => 20, 'bottom' => 60, 'left' => 20],
                                'background_color' => '#f8fafc',
                            ],
                            'tablet' => [],
                            'mobile' => [],
                        ],
                        'advanced' => [],
                    ],
                    'children' => [
                        [
                            'id' => 'el_h1',
                            'type' => 'heading',
                            'settings' => [
                                'content' => [
                                    'title' => 'Welcome to Laravel Page Builder',
                                    'tag' => 'h1',
                                    'alignment' => 'center',
                                ],
                                'style' => ['desktop' => [], 'tablet' => [], 'mobile' => []],
                                'advanced' => [],
                            ],
                            'children' => [],
                        ],
                        [
                            'id' => 'el_text',
                            'type' => 'text-editor',
                            'settings' => [
                                'content' => [
                                    'content' => 'This demo page was created with pagebuilder:seed-demo. Edit it in the visual editor.',
                                ],
                                'style' => [
                                    'desktop' => ['text_align' => 'center'],
                                    'tablet' => [],
                                    'mobile' => [],
                                ],
                                'advanced' => [],
                            ],
                            'children' => [],
                        ],
                        [
                            'id' => 'el_btn',
                            'type' => 'button',
                            'settings' => [
                                'content' => [
                                    'label' => 'Get Started',
                                    'link' => '#',
                                    'alignment' => 'center',
                                    'size' => 'lg',
                                ],
                                'style' => ['desktop' => [], 'tablet' => [], 'mobile' => []],
                                'advanced' => [],
                            ],
                            'children' => [],
                        ],
                    ],
                ],
                [
                    'id' => 'el_features',
                    'type' => 'columns',
                    'settings' => [
                        'content' => ['columns' => 3, 'gap' => 24, 'stack_mobile' => true],
                        'style' => [
                            'desktop' => [
                                'padding' => ['top' => 40, 'right' => 20, 'bottom' => 40, 'left' => 20],
                            ],
                            'tablet' => [],
                            'mobile' => [],
                        ],
                        'advanced' => [],
                    ],
                    'children' => [
                        $this->iconBox('el_f1', '★', 'Drag & Drop', 'Build pages visually without writing code.'),
                        $this->iconBox('el_f2', '⌘', '27 Widgets', 'Headings, media, layouts, and advanced blocks.'),
                        $this->iconBox('el_f3', '⚙', 'Extensible', 'Register your own widgets in minutes.'),
                    ],
                ],
            ],
        ];

        $page = $create->execute([
            'title'           => 'Demo Page',
            'slug'            => $slug,
            'status'          => 'draft',
            'seo_title'       => 'Demo Page – Laravel Page Builder',
            'seo_description' => 'Sample page generated by the pagebuilder:seed-demo command.',
            'content'         => $content,
        ]);

        if ($this->option('publish')) {
            $publish->execute($page);
            $this->info("Demo page published at /{$slug}");
        } else {
            $this->info("Demo page created as draft (ID {$page->id}). Edit at admin pagebuilder UI.");
        }

        return self::SUCCESS;
    }

    protected function iconBox(string $id, string $icon, string $title, string $text): array
    {
        return [
            'id' => $id,
            'type' => 'icon-box',
            'settings' => [
                'content' => [
                    'icon' => $icon,
                    'title' => $title,
                    'text' => $text,
                    'alignment' => 'center',
                ],
                'style' => ['desktop' => [], 'tablet' => [], 'mobile' => []],
                'advanced' => [],
            ],
            'children' => [],
        ];
    }
}

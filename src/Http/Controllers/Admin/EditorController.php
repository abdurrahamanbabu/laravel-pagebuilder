<?php

declare (strict_types = 1);

namespace AbdurRahaman\PageBuilder\Http\Controllers\Admin;

use AbdurRahaman\PageBuilder\Actions\RenderPageAction;
use AbdurRahaman\PageBuilder\Actions\UpdatePageAction;
use AbdurRahaman\PageBuilder\Http\Requests\SaveEditorRequest;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Services\WidgetManager;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class EditorController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        protected WidgetManager $widgets
    ) {}

    /**
     * Show the visual page builder editor.
     */
    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return view('pagebuilder::admin.editor', [
            'page'    => $page,
            'widgets' => $this->getEditorWidgets(),
            'config'  => [
                'saveUrl'         => route('pagebuilder.pages.save-content', $page),
                'publishUrl'      => route('pagebuilder.pages.publish', $page),
                'previewUrl'      => route('pagebuilder.pages.preview', $page),
                'pagesUrl'        => route('pagebuilder.pages.index'),
                'templatesUrl'    => route('pagebuilder.templates.index'),
                'saveTemplateUrl' => route('pagebuilder.pages.save-template', $page),
                'revisionsUrl'    => route('pagebuilder.pages.revisions.index', $page),
                'uploadUrl'       => route('pagebuilder.assets.upload'),
                'csrfToken'       => csrf_token(),
                'maxNesting'      => config('pagebuilder.editor.max_nesting', 20),
                'autosave'        => config('pagebuilder.editor.autosave', 30),
                'responsive'      => config('pagebuilder.editor.responsive', true),
                'history'         => config('pagebuilder.editor.history', true),
            ],
        ]);
    }

    /**
     * AJAX: save the page content JSON from the editor.
     */
    public function saveContent(
        SaveEditorRequest $request,
        Page $page,
        UpdatePageAction $action
    ): JsonResponse {
        $this->authorize('update', $page);

        $page = $action->execute(
            $page,
            [
                'content' => $request->validated('content'),
                'title'   => $request->input('title', $page->title),
            ],
            $request->user()?->id,
            createRevision: true
        );

        // UpdatePageAction already re-renders via RenderPageAction

        return response()->json([
            'success' => true,
            'message' => 'Page saved successfully.',
            'page'    => [
                'id'         => $page->id,
                'title'      => $page->title,
                'slug'       => $page->slug,
                'status'     => $page->status,
                'updated_at' => $page->updated_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * Preview the page (rendered content or placeholder).
     */
    public function preview(Page $page, RenderPageAction $renderPage): View
    {
        $this->authorize('view', $page);

        $layout  = config('pagebuilder.frontend.layout', 'layouts.master');
        $section = config('pagebuilder.frontend.section', 'content');

        // Always render fresh for admin preview (no cache)
        $content = $renderPage->execute($page, useCache: false);

        return view('pagebuilder::frontend.page', [
            'page'    => $page,
            'content' => $content,
            'layout'  => $layout,
            'section' => $section,
        ]);
    }

    /**
     * Widget definitions for the editor sidebar.
     * Full widget classes arrive in Phase 3; here we provide the schema the JS needs.
     */
    protected function getEditorWidgets(): array
    {
        // Prefer registered widgets when available
        if ($this->widgets->getWidgets()->isNotEmpty()) {
            return $this->widgets->toEditorArray();
        }

        // Fallback static list for Phase 2 (editor UI works before real widgets exist)
        return $this->getPlaceholderWidgets();
    }

    protected function getPlaceholderWidgets(): array
    {
        return [
            // Basic
            $this->placeholder('heading', 'Heading', 'basic', 'bi-type-h1', [
                'title'     => 'Add Your Heading',
                'tag'       => 'h2',
                'alignment' => 'left',
            ], true),
            $this->placeholder('text-editor', 'Text Editor', 'basic', 'bi-text-left', [
                'content' => 'Add your text here...',
            ]),
            $this->placeholder('image', 'Image', 'basic', 'bi-image', [
                'src' => '',
                'alt' => '',
            ]),
            $this->placeholder('video', 'Video', 'basic', 'bi-play-circle', [
                'url' => '',
            ]),
            $this->placeholder('button', 'Button', 'basic', 'bi-hand-index', [
                'label' => 'Click Here',
                'link'  => '#',
            ]),
            $this->placeholder('icon', 'Icon', 'basic', 'bi-star', [
                'icon' => 'star',
            ]),
            $this->placeholder('divider', 'Divider', 'basic', 'bi-hr', []),
            $this->placeholder('spacer', 'Spacer', 'basic', 'bi-distribute-vertical', [
                'height' => 40,
            ]),
            $this->placeholder('html', 'HTML', 'basic', 'bi-code-slash', [
                'html' => '',
            ]),
            $this->placeholder('image-box', 'Image Box', 'basic', 'bi-card-image', [
                'image' => '',
                'title' => 'Title',
                'text'  => 'Description',
            ]),
            $this->placeholder('icon-box', 'Icon Box', 'basic', 'bi-box', [
                'icon'  => 'star',
                'title' => 'Title',
                'text'  => 'Description',
            ]),

            // Layout
            $this->placeholder('container', 'Container', 'layout', 'bi-bounding-box', [
                'width' => 'boxed',
            ], true, true),
            $this->placeholder('section', 'Section', 'layout', 'bi-layout-three-columns', [
                'width' => 'full',
            ], true, true),
            $this->placeholder('inner-container', 'Inner Container', 'layout', 'bi-box-seam', [
                'width' => 'boxed',
            ], true, true),
            $this->placeholder('columns', 'Columns', 'layout', 'bi-layout-sidebar', [
                'columns' => 2,
            ], true, true),
            $this->placeholder('grid', 'Grid', 'layout', 'bi-grid-3x3', [
                'columns' => 3,
            ], true, true),

            // Advanced
            $this->placeholder('accordion', 'Accordion', 'advanced', 'bi-chevron-bar-expand', [
                'items' => [],
            ]),
            $this->placeholder('tabs', 'Tabs', 'advanced', 'bi-segmented-nav', [
                'tabs' => [],
            ]),
            $this->placeholder('toggle', 'Toggle', 'advanced', 'bi-toggle-on', [
                'title'   => 'Toggle Title',
                'content' => '',
            ]),
            $this->placeholder('counter', 'Counter', 'advanced', 'bi-123', [
                'number' => 100,
                'suffix' => '',
            ]),
            $this->placeholder('progress-bar', 'Progress Bar', 'advanced', 'bi-bar-chart', [
                'percent' => 75,
            ]),
            $this->placeholder('testimonials', 'Testimonials', 'advanced', 'bi-chat-quote', [
                'items' => [],
            ]),
            $this->placeholder('pricing-table', 'Pricing Table', 'advanced', 'bi-currency-dollar', [
                'plans' => [],
            ]),
            $this->placeholder('team-member', 'Team Member', 'advanced', 'bi-person', [
                'name' => 'John Doe',
                'role' => 'Designer',
            ]),
            $this->placeholder('social-icons', 'Social Icons', 'advanced', 'bi-share', [
                'networks' => [],
            ]),
            $this->placeholder('google-map', 'Google Map', 'advanced', 'bi-geo-alt', [
                'address' => '',
            ]),
            $this->placeholder('contact-form', 'Contact Form', 'advanced', 'bi-envelope', [
                'fields' => [],
            ]),
        ];
    }

    protected function placeholder(
        string $name,
        string $title,
        string $category,
        string $icon,
        array $defaults = [],
        bool $hasContent = true,
        bool $isContainer = false
    ): array {
        return [
            'name'              => $name,
            'title'             => $title,
            'category'          => $category,
            'icon'              => $icon,
            'is_container'      => $isContainer,
            'default_settings'  => [
                'content'  => $defaults,
                'style'    => [
                    'desktop' => [],
                    'tablet'  => [],
                    'mobile'  => [],
                ],
                'advanced' => [
                    'css_id'      => null,
                    'css_classes' => [],
                    'attributes'  => [],
                    'visibility'  => [
                        'desktop' => true,
                        'tablet'  => true,
                        'mobile'  => true,
                    ],
                ],
            ],
            'content_controls'  => $this->defaultContentControls($name, $defaults),
            'style_controls'    => $this->defaultStyleControls(),
            'advanced_controls' => $this->defaultAdvancedControls(),
        ];
    }

    protected function defaultContentControls(string $name, array $defaults): array
    {
        $controls = [];

        foreach ($defaults as $key => $value) {
            $type = match (true) {
                is_bool($value)  => 'toggle',
                is_int($value)   => 'number',
                is_array($value) => 'repeater',
                default          => 'text',
            };

            if (in_array($key, ['content', 'html', 'text'], true)) {
                $type = 'textarea';
            }
            if (in_array($key, ['src', 'image', 'url', 'link'], true)) {
                $type = 'url';
            }
            if ($key === 'tag') {
                $type = 'select';
            }
            if ($key === 'alignment') {
                $type = 'select';
            }

            $controls[] = [
                'name'    => $key,
                'label'   => ucwords(str_replace('_', ' ', $key)),
                'type'    => $type,
                'default' => $value,
                'options' => match ($key) {
                    'tag'       => [
                        ['value' => 'h1', 'label' => 'H1'],
                        ['value' => 'h2', 'label' => 'H2'],
                        ['value' => 'h3', 'label' => 'H3'],
                        ['value' => 'h4', 'label' => 'H4'],
                        ['value' => 'h5', 'label' => 'H5'],
                        ['value' => 'h6', 'label' => 'H6'],
                    ],
                    'alignment' => [
                        ['value' => 'left', 'label' => 'Left'],
                        ['value' => 'center', 'label' => 'Center'],
                        ['value' => 'right', 'label' => 'Right'],
                    ],
                    'width'     => [
                        ['value' => 'boxed', 'label' => 'Boxed'],
                        ['value' => 'full', 'label' => 'Full Width'],
                    ],
                    default     => null,
                },
            ];
        }

        return $controls;
    }

    protected function defaultStyleControls(): array
    {
        return [
            ['name' => 'text_color', 'label' => 'Text Color', 'type' => 'color', 'default' => ''],
            ['name' => 'background_color', 'label' => 'Background', 'type' => 'color', 'default' => ''],
            ['name' => 'font_size', 'label' => 'Font Size', 'type' => 'number', 'default' => null, 'unit' => 'px'],
            ['name' => 'font_weight', 'label' => 'Font Weight', 'type' => 'select', 'default' => '', 'options' => [
                ['value' => '', 'label' => 'Default'],
                ['value' => '300', 'label' => 'Light'],
                ['value' => '400', 'label' => 'Normal'],
                ['value' => '600', 'label' => 'Semi Bold'],
                ['value' => '700', 'label' => 'Bold'],
            ]],
            ['name' => 'text_align', 'label' => 'Alignment', 'type' => 'select', 'default' => '', 'options' => [
                ['value' => '', 'label' => 'Default'],
                ['value' => 'left', 'label' => 'Left'],
                ['value' => 'center', 'label' => 'Center'],
                ['value' => 'right', 'label' => 'Right'],
            ]],
            ['name' => 'padding', 'label' => 'Padding', 'type' => 'dimensions', 'default' => ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0]],
            ['name' => 'margin', 'label' => 'Margin', 'type' => 'dimensions', 'default' => ['top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0]],
            ['name' => 'border_radius', 'label' => 'Border Radius', 'type' => 'number', 'default' => 0, 'unit' => 'px'],
            ['name' => 'opacity', 'label' => 'Opacity', 'type' => 'slider', 'default' => 1, 'min' => 0, 'max' => 1, 'step' => 0.05],
        ];
    }

    protected function defaultAdvancedControls(): array
    {
        return [
            ['name' => 'css_id', 'label' => 'CSS ID', 'type' => 'text', 'default' => ''],
            ['name' => 'css_classes', 'label' => 'CSS Classes', 'type' => 'text', 'default' => ''],
            ['name' => 'visibility_desktop', 'label' => 'Show on Desktop', 'type' => 'toggle', 'default' => true],
            ['name' => 'visibility_tablet', 'label' => 'Show on Tablet', 'type' => 'toggle', 'default' => true],
            ['name' => 'visibility_mobile', 'label' => 'Show on Mobile', 'type' => 'toggle', 'default' => true],
            ['name' => 'z_index', 'label' => 'Z-Index', 'type' => 'number', 'default' => null],
        ];
    }
}

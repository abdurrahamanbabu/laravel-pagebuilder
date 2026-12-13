<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ $config['csrfToken'] }}">
    <title>Editor – {{ $page->title }}</title>

    <link rel="stylesheet" href="{{ route('pagebuilder.asset', ['type' => 'css', 'file' => 'editor.css']) }}">
    <style>
        .pb-icon {
            display: inline-flex;
            width: 20px;
            height: 20px;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body class="pb-editor-body">

    {{-- ============================================================
     TOP TOOLBAR
     ============================================================ --}}
    <header class="pb-toolbar" id="pb-toolbar">
        <div class="pb-toolbar-left">
            <a href="{{ $config['pagesUrl'] }}" class="pb-btn pb-btn-ghost" title="Back to pages">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="pb-toolbar-title">
                <input type="text" id="pb-page-title" class="pb-title-input" value="{{ $page->title }}"
                    title="Page title">
                <span class="pb-status-badge pb-status-{{ $page->status }}"
                    id="pb-status-badge">{{ ucfirst($page->status) }}</span>
            </div>
        </div>

        <div class="pb-toolbar-center">
            <div class="pb-device-switcher" id="pb-device-switcher">
                <button type="button" class="pb-device-btn is-active" data-device="desktop" title="Desktop">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="2" y="3" width="20" height="14" rx="2" />
                        <path d="M8 21h8M12 17v4" />
                    </svg>
                </button>
                <button type="button" class="pb-device-btn" data-device="tablet" title="Tablet">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="4" y="2" width="16" height="20" rx="2" />
                        <path d="M12 18h.01" />
                    </svg>
                </button>
                <button type="button" class="pb-device-btn" data-device="mobile" title="Mobile">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="5" y="2" width="14" height="20" rx="2" />
                        <path d="M12 18h.01" />
                    </svg>
                </button>
            </div>

            <div class="pb-history-btns">
                <button type="button" class="pb-btn pb-btn-ghost" id="pb-undo" title="Undo (Ctrl+Z)" disabled>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M3 7v6h6" />
                        <path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6.7 2.9L3 13" />
                    </svg>
                </button>
                <button type="button" class="pb-btn pb-btn-ghost" id="pb-redo" title="Redo (Ctrl+Y)" disabled>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M21 7v6h-6" />
                        <path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6.7 2.9L21 13" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="pb-toolbar-right">
            <span class="pb-save-indicator" id="pb-save-indicator"></span>
            <button type="button" class="pb-btn pb-btn-ghost" id="pb-save-template-btn" title="Save as template">
                Template
            </button>
            <button type="button" class="pb-btn pb-btn-ghost" id="pb-preview-btn" title="Preview">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                Preview
            </button>
            <button type="button" class="pb-btn pb-btn-secondary" id="pb-save-btn">
                Save
            </button>
            <button type="button" class="pb-btn pb-btn-primary" id="pb-publish-btn">
                {{ $page->status === 'published' ? 'Update' : 'Publish' }}
            </button>
        </div>
    </header>

    {{-- ============================================================
     MAIN EDITOR LAYOUT
     ============================================================ --}}
    <div class="pb-editor" id="pb-editor">

        {{-- LEFT SIDEBAR: Widgets --}}
        <aside class="pb-sidebar pb-sidebar-left" id="pb-sidebar-left">
            <div class="pb-sidebar-header">
                <h3>Elements</h3>
                <div class="pb-search-wrap">
                    <input type="search" id="pb-widget-search" class="pb-search-input"
                        placeholder="Search widgets...">
                </div>
            </div>

            <div class="pb-sidebar-body" id="pb-widget-list">
                @php
                    $categories = [
                        'basic' => 'Basic',
                        'layout' => 'Layout',
                        'advanced' => 'Advanced',
                    ];
                    $grouped = collect($widgets)->groupBy('category');
                @endphp

                @foreach ($categories as $catKey => $catLabel)
                    @if (isset($grouped[$catKey]) && $grouped[$catKey]->isNotEmpty())
                        <div class="pb-widget-category" data-category="{{ $catKey }}">
                            <button type="button" class="pb-category-toggle is-open"
                                data-category="{{ $catKey }}">
                                <span>{{ $catLabel }}</span>
                                <svg class="pb-chevron" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M6 9l6 6 6-6" />
                                </svg>
                            </button>
                            <div class="pb-widget-grid">
                                @foreach ($grouped[$catKey] as $widget)
                                    <div class="pb-widget-item" draggable="true" data-widget="{{ $widget['name'] }}"
                                        data-title="{{ $widget['title'] }}"
                                        data-is-container="{{ $widget['is_container'] ? '1' : '0' }}"
                                        title="{{ $widget['title'] }}">
                                        <div class="pb-widget-icon">
                                            <span class="pb-icon">{{ substr($widget['title'], 0, 1) }}</span>
                                        </div>
                                        <span class="pb-widget-label">{{ $widget['title'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </aside>

        {{-- CENTER: Canvas --}}
        <main class="pb-canvas-wrap" id="pb-canvas-wrap">
            <div class="pb-canvas-scroll">
                <div class="pb-canvas" id="pb-canvas" data-device="desktop">
                    <div class="pb-canvas-inner" id="pb-canvas-inner">
                        {{-- Elements rendered by JS --}}
                        <div class="pb-empty-state" id="pb-empty-state">
                            <div class="pb-empty-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <path d="M12 8v8M8 12h8" />
                                </svg>
                            </div>
                            <h3>Start building your page</h3>
                            <p>Drag widgets from the left panel onto the canvas</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- RIGHT SIDEBAR: Settings --}}
        <aside class="pb-sidebar pb-sidebar-right" id="pb-sidebar-right">
            <div class="pb-sidebar-header">
                <h3 id="pb-settings-title">Settings</h3>
                <button type="button" class="pb-btn pb-btn-ghost pb-btn-sm" id="pb-deselect-btn" title="Deselect"
                    style="display:none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 6L6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="pb-settings-tabs" id="pb-settings-tabs" style="display:none;">
                <button type="button" class="pb-tab is-active" data-tab="content">Content</button>
                <button type="button" class="pb-tab" data-tab="style">Style</button>
                <button type="button" class="pb-tab" data-tab="advanced">Advanced</button>
            </div>

            <div class="pb-sidebar-body" id="pb-settings-body">
                <div class="pb-settings-empty" id="pb-settings-empty">
                    <p>Select an element on the canvas to edit its settings.</p>
                </div>

                <div class="pb-settings-panels" id="pb-settings-panels" style="display:none;">
                    <div class="pb-settings-panel is-active" data-panel="content" id="pb-panel-content"></div>
                    <div class="pb-settings-panel" data-panel="style" id="pb-panel-style"></div>
                    <div class="pb-settings-panel" data-panel="advanced" id="pb-panel-advanced"></div>
                </div>
            </div>

            <div class="pb-element-actions" id="pb-element-actions" style="display:none;">
                <button type="button" class="pb-btn pb-btn-ghost pb-btn-sm" id="pb-duplicate-btn"
                    title="Duplicate">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <rect x="9" y="9" width="13" height="13" rx="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                    Duplicate
                </button>
                <button type="button" class="pb-btn pb-btn-ghost pb-btn-sm pb-btn-danger" id="pb-delete-btn"
                    title="Delete">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path
                            d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z" />
                    </svg>
                    Delete
                </button>
            </div>
        </aside>
    </div>

    {{-- Data for JS --}}
    <script>
        window.PageBuilderConfig = {{ Js::from($config ?? []) }};
        window.PageBuilderWidgets = {{ Js::from($widgets ?? []) }};

        window.PageBuilderContent =
            {{ Js::from(
                $page?->content ?? [
                    'version' => '1.0.0',
                    'meta' => [],
                    'settings' => [],
                    'elements' => [],
                ],
            ) }};

        window.PageBuilderPage =
            {{ Js::from([
                'id' => $page?->id,
                'title' => $page?->title,
                'slug' => $page?->slug,
                'status' => $page?->status,
            ]) }};
    </script>

    {{-- Vendor: SortableJS (local) --}}
    <script src="{{ route('pagebuilder.asset', ['type' => 'js', 'file' => 'vendor/Sortable.min.js']) }}"></script>
    {{-- Editor app --}}
    <script src="{{ route('pagebuilder.asset', ['type' => 'js', 'file' => 'editor/app.js']) }}"></script>

</body>

</html>

# Changelog

## [1.1.0] - 2026-12-14

### Added – Phases 8–10

#### Phase 8 – Editor media & template UX
- Image file upload from URL/image controls in the settings panel
- **Save as Template** toolbar action
- Template save endpoint already available from editor

#### Phase 9 – Forms, SEO & CLI
- Public contact form submit route with rate limiting
- `ContactFormSubmitted` event for host listeners
- Contact form widget posts to real endpoint with CSRF
- Optional SEO Blade partial (`frontend/seo.blade.php`)
- Artisan commands:
  - `pagebuilder:list`
  - `pagebuilder:clear-cache`
  - `pagebuilder:seed-demo`

#### Phase 10 – Import/Export & API
- Export page as JSON download
- Import page JSON as new draft
- Optional headless JSON API (`pagebuilder.api.enabled`)
- API: list published pages + show by slug (includes HTML)
- JsonContentValidator tests for depth and custom_js


All notable changes to `abdur-rahaman/laravel-pagebuilder` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-12-14

### Added – Phases 8–10

#### Phase 8 – Editor media & template UX
- Image file upload from URL/image controls in the settings panel
- **Save as Template** toolbar action
- Template save endpoint already available from editor

#### Phase 9 – Forms, SEO & CLI
- Public contact form submit route with rate limiting
- `ContactFormSubmitted` event for host listeners
- Contact form widget posts to real endpoint with CSRF
- Optional SEO Blade partial (`frontend/seo.blade.php`)
- Artisan commands:
  - `pagebuilder:list`
  - `pagebuilder:clear-cache`
  - `pagebuilder:seed-demo`

#### Phase 10 – Import/Export & API
- Export page as JSON download
- Import page JSON as new draft
- Optional headless JSON API (`pagebuilder.api.enabled`)
- API: list published pages + show by slug (includes HTML)
- JsonContentValidator tests for depth and custom_js

## [1.0.0] - 2026-12-14

### Added

#### Phase 1 – Foundation
- Composer package skeleton with Laravel 11/12/13 support
- Service provider, facade, configuration
- Migrations: pages, revisions, templates
- Eloquent models with soft deletes and scopes
- CRUD actions, policies, form requests
- Admin page list / create / meta edit
- Frontend view that extends host master layout only

#### Phase 2 – Visual Editor
- Three-panel Elementor-style editor UI
- Widget sidebar with search and categories
- Drag-and-drop canvas (SortableJS)
- Settings panel (Content / Style / Advanced)
- Undo / redo, device preview modes
- AJAX content save, autosave, keyboard shortcuts

#### Phase 3 – Widget System
- `WidgetInterface` + `AbstractWidget`
- 27 built-in widgets (Basic, Layout, Advanced)
- `PageBuilder::registerWidget()` for custom widgets
- Configurable disabled widgets list

#### Phase 4 – Rendering Engine
- Recursive JSON → HTML rendering
- Nesting depth limit, device visibility
- Cache + `rendered_content` persistence
- XSS-safe defaults, HTML widget sanitization
- Frontend CSS for all widgets

#### Phase 5 – Advanced Features
- Template library (save / list / duplicate / delete)
- Page revision history and restore
- Image asset upload endpoint
- Copy / paste in editor
- Responsive hide/stack CSS helpers

#### Phase 6 – Production Readiness
- Expanded automated tests
- Security documentation and hardening
- PHPUnit configuration
- Packagist-ready metadata

#### Phase 7 – Release Polish
- Full installation & security guides
- CI workflow
- CONTRIBUTING guide
- Stable 1.0.0 release

### Security
- CSRF on all state-changing routes
- Authorization via `PagePolicy`
- Input validation on editor JSON and uploads
- Escaped user text by default
- HTML allowlist for rich content
- Safe URL schemes only
- No PHP/Blade execution from stored content

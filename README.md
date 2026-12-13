# Laravel Page Builder

**abdur-rahaman/laravel-pagebuilder**

Elementor-style visual drag-and-drop page builder for any Laravel application.

[![Tests](https://github.com/abdur-rahaman/laravel-pagebuilder/actions/workflows/tests.yml/badge.svg)](https://github.com/abdur-rahaman/laravel-pagebuilder/actions/workflows/tests.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

> **Version 1.1.0** — Production-ready package (Phases 1–10 complete)

---

## Features

- **Visual editor** – three-panel UI (widgets · canvas · settings)
- **Drag & drop** – nested containers, reorder, duplicate, copy/paste
- **27 built-in widgets** – basic, layout, and advanced
- **JSON content model** – versionable structure, not raw HTML only
- **Host layout safe** – never creates or replaces `layouts.master`
- **Extensible** – register custom widgets via `PageBuilder::registerWidget()`
- **Templates & revisions** – save, reuse, restore
- **Responsive controls** – desktop / tablet / mobile visibility & styles
- **Secure by default** – XSS escaping, HTML allowlist, validated uploads
- **Cached rendering** – optional HTML cache + `rendered_content` column

---

## Requirements

- PHP 8.2+
- Laravel 11, 12, or 13

---

## Quick start

```bash
composer require abdur-rahaman/laravel-pagebuilder
php artisan vendor:publish --tag=pagebuilder-config
php artisan migrate
php artisan storage:link
```

Configure your existing layout in `config/pagebuilder.php`:

```php
'frontend' => [
    'layout'  => 'layouts.master',
    'section' => 'content',
],
```

Open `/admin/pagebuilder/pages` (requires authentication).

Full guide: [docs/INSTALLATION.md](docs/INSTALLATION.md)

---

## Architecture

| Layer | Responsibility |
|-------|----------------|
| Models | `Page`, `PageRevision`, `PageTemplate` |
| Actions | Create / Update / Publish / Render / Duplicate |
| Widgets | `WidgetInterface` + 27 implementations |
| Rendering | JSON tree → HTML (cached) |
| Editor | Blade + SortableJS + vanilla JS (no React/Vue) |
| Security | Policy, Form Requests, HTML sanitization |

**Host layout contract**

```blade
@extends(config('pagebuilder.frontend.layout'))
@section(config('pagebuilder.frontend.section'))
    {!! $content !!}
@endsection
```

The package only fills the section. Header, footer, and global chrome stay yours.

---

## Custom widgets

```php
use AbdurRahaman\PageBuilder\Facades\PageBuilder;

PageBuilder::registerWidget(\App\PageBuilder\Widgets\AlertWidget::class);
```

See [docs/CUSTOM_WIDGET.md](docs/CUSTOM_WIDGET.md).

Disable built-ins:

```php
'widgets' => [
    'disabled' => ['google-map', 'html'],
],
```

---

## Admin routes (default prefix)

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/admin/pagebuilder/pages` | List |
| GET | `/admin/pagebuilder/pages/create` | Create |
| GET | `/admin/pagebuilder/pages/{id}/edit` | Visual editor |
| POST | `/admin/pagebuilder/pages/{id}/content` | AJAX save JSON |
| GET | `/admin/pagebuilder/pages/{id}/preview` | Preview |
| POST | `/admin/pagebuilder/pages/{id}/publish` | Publish |
| GET | `/admin/pagebuilder/pages/{id}/revisions` | Revisions |
| GET | `/admin/pagebuilder/templates` | Templates |
| POST | `/admin/pagebuilder/assets/upload` | Image upload |

Prefix and middleware are configurable.

---

## Security

See [docs/SECURITY.md](docs/SECURITY.md).

Highlights:

- CSRF + auth middleware
- `PagePolicy` (override for roles)
- Escaped text; HTML widget allowlist
- Upload MIME and size limits
- Nesting depth limit; no PHP execution from content

---

## Artisan commands

```bash
php artisan pagebuilder:list
php artisan pagebuilder:clear-cache
php artisan pagebuilder:seed-demo --publish
```

## Import / export

- Export: `GET /admin/pagebuilder/pages/{id}/export`
- Import: `POST /admin/pagebuilder/pages/import` (multipart `file` or JSON `payload`)

## Optional JSON API

Enable in config:

```php
'api' => ['enabled' => true],
```

- `GET /api/pagebuilder/pages`
- `GET /api/pagebuilder/pages/{slug}`

## Testing

```bash
composer install
vendor/bin/phpunit
```

---

## Documentation

| Doc | Description |
|-----|-------------|
| [INSTALLATION.md](docs/INSTALLATION.md) | Install & configure |
| [CUSTOM_WIDGET.md](docs/CUSTOM_WIDGET.md) | Build widgets |
| [SECURITY.md](docs/SECURITY.md) | Threat model & host duties |
| [CHANGELOG.md](CHANGELOG.md) | Release history |
| [CONTRIBUTING.md](CONTRIBUTING.md) | Dev workflow |

---

## Phase summary

| Phase | Focus | Status |
|-------|-------|--------|
| 1 | Foundation, CRUD, models | Done |
| 2 | Visual editor | Done |
| 3 | Widget system | Done |
| 4 | Rendering engine | Done |
| 5 | Templates, revisions, assets | Done |
| 6 | Tests, security, production | Done |
| 7 | Docs, CI, Packagist prep | Done |
| 8 | Editor media upload & templates | Done |
| 9 | Forms, SEO, Artisan CLI | Done |
| 10 | Import/export & JSON API | Done |

---

## License

MIT © Abdur Rahaman

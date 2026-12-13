# Installation

## Requirements

- PHP 8.2, 8.3, or 8.4
- Laravel 11, 12, or 13
- A relational database (MySQL, MariaDB, PostgreSQL, or SQLite)
- Authentication already set up in the host app (`auth` middleware)

## 1. Install via Composer

```bash
composer require abdur-rahaman/laravel-pagebuilder
```

Laravel package auto-discovery registers the service provider and `PageBuilder` facade.

## 2. Publish configuration

```bash
php artisan vendor:publish --tag=pagebuilder-config
```

## 3. Run migrations

```bash
php artisan migrate
```

Creates:

- `pagebuilder_pages`
- `pagebuilder_page_revisions`
- `pagebuilder_templates`

## 4. (Optional) Publish assets and views

```bash
php artisan vendor:publish --tag=pagebuilder-assets
php artisan vendor:publish --tag=pagebuilder-views
```

Assets are also served from the package without publishing via the `pagebuilder.asset` route.

## 5. Configure the host layout

**Critical:** the package never creates or overwrites your master layout.

In `config/pagebuilder.php` (or `.env`):

```php
'frontend' => [
    'layout'  => 'layouts.master', // your existing layout
    'section' => 'content',        // @section name
],
```

Your layout should yield a section, for example:

```blade
{{-- resources/views/layouts/master.blade.php --}}
<html>
<body>
    @include('partials.header')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('styles')
    @stack('scripts')
</body>
</html>
```

## 6. Storage link (for uploads)

```bash
php artisan storage:link
```

Ensure the `public` disk is writable (or change `pagebuilder.storage.disk`).

## 7. Authorization

Override `AbdurRahaman\PageBuilder\Policies\PagePolicy` or define Gates so only trusted roles can edit/publish.

Example:

```php
// AppServiceProvider
Gate::policy(\AbdurRahaman\PageBuilder\Models\Page::class, \App\Policies\PagePolicy::class);
```

## 8. Open the admin UI

Default routes (prefix configurable):

| URL | Purpose |
|-----|---------|
| `/admin/pagebuilder/pages` | Page list |
| `/admin/pagebuilder/pages/create` | Create page |
| `/admin/pagebuilder/pages/{id}/edit` | Visual editor |
| `/admin/pagebuilder/templates` | Templates |

Published pages are available at `/{slug}` when `frontend.route` is enabled.

## 9. Register a custom widget

```php
use AbdurRahaman\PageBuilder\Facades\PageBuilder;

PageBuilder::registerWidget(\App\PageBuilder\Widgets\AlertWidget::class);
```

See [CUSTOM_WIDGET.md](CUSTOM_WIDGET.md).

## Troubleshooting

**Editor CSS/JS 404**  
Ensure the app can resolve `route('pagebuilder.asset', ...)`, or publish assets to `public/vendor/pagebuilder`.

**Layout not found**  
Set `pagebuilder.frontend.layout` to an existing view name.

**403 on admin routes**  
Check `auth` middleware and `PagePolicy`.

**Images not showing**  
Run `php artisan storage:link` and verify disk configuration.

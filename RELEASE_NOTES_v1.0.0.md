# Laravel Page Builder v1.0.0

Elementor-style visual drag-and-drop page builder for Laravel 11/12/13.

## Install

```bash
composer require abdur-rahaman/laravel-pagebuilder
php artisan vendor:publish --tag=pagebuilder-config
php artisan migrate
php artisan storage:link
```

Configure host layout in `config/pagebuilder.php`:

```php
'frontend' => [
    'layout'  => 'layouts.master',
    'section' => 'content',
],
```

Admin UI: `/admin/pagebuilder/pages`

## Highlights

- Visual three-panel editor (widgets · canvas · settings)
- Drag & drop with nested containers (SortableJS)
- 27 built-in widgets (basic, layout, advanced)
- JSON content model + recursive HTML renderer
- Templates, revisions, import/export
- Image uploads, contact form event, SEO partial
- Optional JSON API
- Artisan: `pagebuilder:list`, `pagebuilder:clear-cache`, `pagebuilder:seed-demo`
- Never replaces host `layouts.master`

## Requirements

- PHP 8.2+
- Laravel 11, 12, or 13

## Docs

- [Installation](docs/INSTALLATION.md)
- [Custom widgets](docs/CUSTOM_WIDGET.md)
- [Security](docs/SECURITY.md)
- [Forms & API](docs/FORMS_AND_API.md)

## License

MIT

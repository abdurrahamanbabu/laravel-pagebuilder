# Performance

## Rendering cache

Rendered HTML is stored in:

1. Application cache (`pagebuilder.cache.*`)
2. `pagebuilder_pages.rendered_content` column

On content update or publish, both are invalidated and rebuilt.

```php
'cache' => [
    'enabled' => true,
    'ttl'     => 3600,
    'key'     => 'pagebuilder.page.{id}',
],
```

For multi-server setups, use Redis/Memcached as the cache store so all nodes share keys.

## Recommendations

1. **Keep nesting reasonable** – default max depth is 20; deep trees increase render cost.
2. **Avoid huge HTML widgets** – large raw HTML blocks are sanitized on every render if cache is cold.
3. **Eager load when listing** – page index already paginates; avoid loading `content` JSON on list views (the model only selects needed columns if you customize queries).
4. **CDN for images** – point `pagebuilder.storage` at a disk backed by S3 + CDN when traffic grows.
5. **OpCache** – ensure PHP OPcache is enabled in production for widget classes.

## Measuring

```php
use AbdurRahaman\PageBuilder\Actions\RenderPageAction;

$html = app(RenderPageAction::class)->execute($page, useCache: true);
```

Compare timings with `useCache: false` during development to spot expensive widgets.

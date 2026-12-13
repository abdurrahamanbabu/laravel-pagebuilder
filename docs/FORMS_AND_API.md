# Forms, CLI, Import/Export & API

## Contact form

Rendered contact forms POST to `route('pagebuilder.form.submit')` with rate limiting (10/min per IP).

Listen in your app:

```php
use AbdurRahaman\PageBuilder\Events\ContactFormSubmitted;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;

Event::listen(ContactFormSubmitted::class, function (ContactFormSubmitted $event) {
    // Mail::to(config('mail.from.address'))->send(...);
    logger()->info('Contact form', [
        'name' => $event->name,
        'email' => $event->email,
        'message' => $event->message,
        'page_id' => $event->page?->id,
    ]);
});
```

## SEO

In your master layout `<head>`:

```blade
@includeIf('pagebuilder::frontend.seo')
```

The frontend controller shares `$page` when a builder page is shown.

## Artisan

| Command | Description |
|---------|-------------|
| `pagebuilder:list` | Table of pages |
| `pagebuilder:clear-cache {--page=} {--all}` | Clear HTML cache |
| `pagebuilder:seed-demo {--publish} {--force}` | Sample page |

## Import / export

Export returns a JSON document with format marker `abdur-rahaman/laravel-pagebuilder`. Import creates a **draft** page and re-renders HTML.

## JSON API

Set `PAGEBUILDER_API=true` or `config('pagebuilder.api.enabled')`.

| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/pagebuilder/pages` | Paginated published pages |
| GET | `/api/pagebuilder/pages/{slug}` | Content JSON + rendered HTML |

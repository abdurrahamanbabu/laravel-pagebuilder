# Security

This document describes the security model of `abdur-rahaman/laravel-pagebuilder` and recommendations for host applications.

## Threat model

The page builder stores structured JSON and renders HTML into the host layout. Primary risks:

1. **XSS** via widget content or custom HTML
2. **Unauthorized editing / publishing**
3. **Malicious file uploads**
4. **CSRF** on save/publish endpoints
5. **JSON / nesting DoS** (deep trees, large payloads)

## Built-in mitigations

| Risk | Mitigation |
|------|------------|
| XSS (text) | All user text passed through Laravel `e()` by default |
| XSS (HTML widget) | Scripts, event handlers, `javascript:` URLs stripped; tag allowlist from config |
| CSRF | Laravel `web` middleware + CSRF token on editor AJAX |
| Auth | Configurable middleware (`auth` by default) + `PagePolicy` |
| Uploads | MIME allowlist, max size, UUID filenames, no PHP execution path |
| Nesting DoS | `editor.max_nesting` (default 20) |
| Unknown widgets | Skipped with HTML comment; never executed as code |
| Custom CSS | Closing `</style>` stripped from page-level CSS |

## Configuration

```php
// config/pagebuilder.php
'security' => [
    'html_purifier'     => true,
    'allowed_html_tags' => [ /* ... */ ],
    'max_upload_size'   => 5120, // KB
    'allowed_mimes'     => [
        'image/jpeg', 'image/png', 'image/webp', 'image/gif',
    ],
],
```

## Host application responsibilities

1. **Tighten `PagePolicy`** – default allows any authenticated user. Restrict to admins/editors.
2. **Rate limit** save/upload routes if exposed to many users:

```php
RateLimiter::for('pagebuilder', function (Request $request) {
    return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
});
```

3. **CSP** – Prefer a Content-Security-Policy that blocks inline scripts from untrusted sources. Tab widget uses a small inline script; consider moving it to a static asset if CSP is strict.
4. **Storage disk** – Use a non-public disk only if you serve images through a controller; default `public` is fine for trusted editors.
5. **Disable unused widgets** – especially `html`, `google-map`, `contact-form` if not needed.

## What the package will never do

- Execute PHP or Blade from page content
- Eval JavaScript from stored JSON (except the fixed tabs helper in frontend HTML)
- Accept widget class names from user input at runtime
- Replace or modify the host `layouts.master` (or configured layout)

## Reporting vulnerabilities

Please report security issues privately to the package maintainer. Do not open public GitHub issues for undisclosed vulnerabilities.

# Contributing

Thank you for considering contributing to Laravel Page Builder.

## Development setup

```bash
git clone https://github.com/abdur-rahaman/laravel-pagebuilder.git
cd laravel-pagebuilder
composer install
vendor/bin/phpunit
```

## Coding standards

- PHP 8.2+ with strict types
- Follow existing namespace and directory structure
- Prefer Actions / Services over fat controllers
- Run Laravel Pint before committing:

```bash
vendor/bin/pint
```

## Adding a built-in widget

1. Create a class under `src/Widgets/{Basic|Layout|Advanced}/`
2. Extend `AbstractWidget` and implement required methods
3. Register the class in `PageBuilderServiceProvider::registerWidgets()`
4. Add a unit test that asserts `render()` escapes unsafe input
5. Document any new control types in `docs/CUSTOM_WIDGET.md`

## Tests

```bash
vendor/bin/phpunit
vendor/bin/phpunit --testsuite=Unit
vendor/bin/phpunit --filter=PageRendererTest
```

## Pull requests

- Target the `main` branch
- Include tests for new behaviour
- Do not commit `vendor/` or secrets
- Keep the host layout contract: never ship or overwrite `layouts.master`

## Security

Report vulnerabilities privately (see [docs/SECURITY.md](docs/SECURITY.md)).

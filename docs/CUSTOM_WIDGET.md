# Creating a Custom Widget

Third-party packages and host applications can register their own widgets.

## 1. Create the widget class

```php
<?php

namespace App\PageBuilder\Widgets;

use AbdurRahaman\PageBuilder\Widgets\AbstractWidget;
use AbdurRahaman\PageBuilder\Rendering\RenderContext;

class AlertWidget extends AbstractWidget
{
    public function getName(): string
    {
        return 'alert';
    }

    public function getTitle(): string
    {
        return 'Alert Box';
    }

    public function getCategory(): string
    {
        return 'basic'; // basic | layout | advanced
    }

    public function getIcon(): string
    {
        return 'exclamation-triangle';
    }

    public function getDefaultSettings(): array
    {
        return $this->baseSettings([
            'message' => 'This is an alert.',
            'type'    => 'info',
        ]);
    }

    public function getContentControls(): array
    {
        return [
            [
                'name'    => 'message',
                'label'   => 'Message',
                'type'    => 'textarea',
                'default' => 'This is an alert.',
            ],
            [
                'name'    => 'type',
                'label'   => 'Type',
                'type'    => 'select',
                'default' => 'info',
                'options' => [
                    ['value' => 'info', 'label' => 'Info'],
                    ['value' => 'success', 'label' => 'Success'],
                    ['value' => 'warning', 'label' => 'Warning'],
                    ['value' => 'danger', 'label' => 'Danger'],
                ],
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'content.message' => ['nullable', 'string', 'max:2000'],
            'content.type'    => ['nullable', 'in:info,success,warning,danger'],
        ];
    }

    public function render(array $settings, array $children, RenderContext $context): string
    {
        $content = $this->content($settings);
        $message = $this->text($content['message'] ?? '', $context);
        $type    = in_array($content['type'] ?? 'info', ['info', 'success', 'warning', 'danger'], true)
            ? $content['type']
            : 'info';

        return sprintf(
            '<div %s><div class="pb-alert pb-alert-%s" role="alert">%s</div></div>',
            $this->wrapperAttributes($settings, $context),
            e($type),
            $message
        );
    }
}
```

## 2. Register the widget

In a service provider (`AppServiceProvider` or your package provider):

```php
use AbdurRahaman\PageBuilder\Facades\PageBuilder;
use App\PageBuilder\Widgets\AlertWidget;

public function boot(): void
{
    PageBuilder::registerWidget(AlertWidget::class);
}
```

## 3. Control types available

| Type | Description |
|------|-------------|
| `text` | Single-line text |
| `textarea` | Multi-line text |
| `number` | Numeric input |
| `url` | URL input |
| `color` | Color picker |
| `select` | Dropdown (`options` array required) |
| `toggle` | Boolean switch |
| `slider` | Range input (`min`, `max`, `step`) |
| `dimensions` | Top/right/bottom/left |
| `repeater` | Reserved for future list editors |

## 4. Container widgets

Override `isContainer()` to return `true` if the widget can hold children:

```php
public function isContainer(): bool
{
    return true;
}
```

Children are passed as an array of already-rendered HTML strings in `render()`.

## 5. Disabling built-in widgets

In `config/pagebuilder.php`:

```php
'widgets' => [
    'disabled' => [
        'google-map',
        'contact-form',
    ],
],
```

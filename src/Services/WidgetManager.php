<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Services;

use AbdurRahaman\PageBuilder\Contracts\WidgetInterface;
use AbdurRahaman\PageBuilder\Exceptions\InvalidWidgetException;
use Illuminate\Support\Collection;

class WidgetManager
{
    /** @var Collection<string, WidgetInterface> */
    protected Collection $widgets;

    public function __construct()
    {
        $this->widgets = collect();
    }

    /**
     * Register a widget class.
     *
     * @param  class-string<WidgetInterface>  $widgetClass
     */
    public function registerWidget(string $widgetClass): void
    {
        if (! is_subclass_of($widgetClass, WidgetInterface::class)) {
            throw new InvalidWidgetException(
                "Class [{$widgetClass}] must implement WidgetInterface."
            );
        }

        /** @var WidgetInterface $instance */
        $instance = app($widgetClass);
        $name = $instance->getName();

        if ($this->widgets->has($name)) {
            throw new InvalidWidgetException(
                "Widget [{$name}] is already registered."
            );
        }

        $disabled = config('pagebuilder.widgets.disabled', []);
        if (in_array($name, $disabled, true)) {
            return;
        }

        $this->widgets->put($name, $instance);
    }

    public function getWidget(string $name): ?WidgetInterface
    {
        return $this->widgets->get($name);
    }

    /**
     * @return Collection<string, WidgetInterface>
     */
    public function getWidgets(): Collection
    {
        return $this->widgets;
    }

    /**
     * @return Collection<string, WidgetInterface>
     */
    public function getWidgetsByCategory(string $category): Collection
    {
        return $this->widgets->filter(
            fn (WidgetInterface $w) => $w->getCategory() === $category
        );
    }

    public function getCategories(): array
    {
        return $this->widgets
            ->map(fn (WidgetInterface $w) => $w->getCategory())
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Serialize widgets for the editor frontend.
     */
    public function toEditorArray(): array
    {
        return $this->widgets->map(function (WidgetInterface $widget) {
            return [
                'name'             => $widget->getName(),
                'title'            => $widget->getTitle(),
                'category'         => $widget->getCategory(),
                'icon'             => $widget->getIcon(),
                'is_container'     => $widget->isContainer(),
                'default_settings' => $widget->getDefaultSettings(),
                'content_controls' => $widget->getContentControls(),
                'style_controls'   => $widget->getStyleControls(),
                'advanced_controls'=> $widget->getAdvancedControls(),
            ];
        })->values()->all();
    }

    public function has(string $name): bool
    {
        return $this->widgets->has($name);
    }
}

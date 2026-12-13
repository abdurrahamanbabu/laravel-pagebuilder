<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Facades;

use Illuminate\Support\Facades\Facade;
use AbdurRahaman\PageBuilder\Services\WidgetManager;

/**
 * @method static void registerWidget(string $widgetClass)
 * @method static \AbdurRahaman\PageBuilder\Contracts\WidgetInterface|null getWidget(string $name)
 * @method static array getWidgets()
 * @method static array getWidgetsByCategory(string $category)
 * @method static array getCategories()
 *
 * @see \AbdurRahaman\PageBuilder\Services\WidgetManager
 */
class PageBuilder extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WidgetManager::class;
    }
}

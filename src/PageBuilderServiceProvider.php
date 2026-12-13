<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder;

use AbdurRahaman\PageBuilder\Services\WidgetManager;
use AbdurRahaman\PageBuilder\Services\TemplateManager;
use AbdurRahaman\PageBuilder\Services\AssetManager;
use AbdurRahaman\PageBuilder\Services\CacheService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use AbdurRahaman\PageBuilder\Models\Page;
use AbdurRahaman\PageBuilder\Policies\PagePolicy;

class PageBuilderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/pagebuilder.php',
            'pagebuilder'
        );

        $this->app->singleton(WidgetManager::class, function ($app) {
            return new WidgetManager();
        });

        $this->app->singleton(TemplateManager::class, function ($app) {
            return new TemplateManager();
        });

        $this->app->singleton(AssetManager::class, function ($app) {
            return new AssetManager(
                config('pagebuilder.storage.disk'),
                config('pagebuilder.storage.path')
            );
        });

        $this->app->singleton(CacheService::class, function ($app) {
            return new CacheService(
                config('pagebuilder.cache.enabled'),
                config('pagebuilder.cache.ttl'),
                config('pagebuilder.cache.key')
            );
        });

        $this->app->singleton(\AbdurRahaman\PageBuilder\Rendering\WidgetRenderer::class);
        $this->app->singleton(\AbdurRahaman\PageBuilder\Contracts\RendererInterface::class, \AbdurRahaman\PageBuilder\Rendering\PageRenderer::class);

        $this->app->alias(WidgetManager::class, 'pagebuilder.widgets');
        $this->app->alias(TemplateManager::class, 'pagebuilder.templates');
    }

    public function boot(): void
    {
        if (! config('pagebuilder.enabled', true)) {
            return;
        }

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'pagebuilder');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'pagebuilder');

        $this->registerRoutes();
        $this->registerPublishing();
        $this->registerPolicies();
        $this->registerWidgets();
        $this->registerCommands();
    }

    protected function registerRoutes(): void
    {
        $prefix = config('pagebuilder.route.prefix', 'admin/pagebuilder');
        $middleware = config('pagebuilder.route.middleware', ['web', 'auth']);
        $namePrefix = config('pagebuilder.route.name_prefix', 'pagebuilder.');

        Route::group([
            'prefix'     => $prefix,
            'middleware' => $middleware,
            'as'         => $namePrefix,
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        });

        if (config('pagebuilder.frontend.route', true)) {
            Route::middleware('web')
                ->group(function () {
                    $this->loadRoutesFrom(__DIR__ . '/../routes/frontend.php');
                });
        }

        // Public contact form endpoint (rate limited in controller)
        Route::post('pagebuilder/form', \AbdurRahaman\PageBuilder\Http\Controllers\Admin\FormSubmissionController::class . '@store')
            ->middleware('web')
            ->name('pagebuilder.form.submit');

        // Optional JSON API
        if (config('pagebuilder.api.enabled', false)) {
            Route::group([
                'prefix'     => config('pagebuilder.api.prefix', 'api/pagebuilder'),
                'middleware' => config('pagebuilder.api.middleware', ['api']),
                'as'         => 'pagebuilder.api.',
            ], function () {
                $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');
            });
        }

        // Development-friendly asset serving (works without publishing)
        Route::get('vendor/pagebuilder/{type}/{file}', function (string $type, string $file) {
            $allowed = ['js', 'css'];
            if (! in_array($type, $allowed, true)) {
                abort(404);
            }

            // Prevent path traversal
            $file = str_replace(['..', '\\'], '', $file);
            $base = __DIR__ . '/../resources/' . $type;
            $path = $base . '/' . $file;

            // Also support nested paths like editor/app.js or vendor/Sortable.min.js
            if (! is_file($path)) {
                abort(404);
            }

            $mime = $type === 'css' ? 'text/css' : 'application/javascript';

            return response()->file($path, [
                'Content-Type'  => $mime . '; charset=UTF-8',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        })->where(['type' => 'js|css', 'file' => '.*'])->name('pagebuilder.asset');
    }

    protected function registerPublishing(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/pagebuilder.php' => config_path('pagebuilder.php'),
            ], 'pagebuilder-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/pagebuilder'),
            ], 'pagebuilder-views');

            $this->publishes([
                __DIR__ . '/../resources/js' => public_path('vendor/pagebuilder/js'),
                __DIR__ . '/../resources/css' => public_path('vendor/pagebuilder/css'),
            ], 'pagebuilder-assets');

            $this->publishes([
                __DIR__ . '/../resources/lang' => lang_path('vendor/pagebuilder'),
            ], 'pagebuilder-lang');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'pagebuilder-migrations');
        }
    }

    protected function registerPolicies(): void
    {
        Gate::policy(Page::class, PagePolicy::class);
    }

    protected function registerWidgets(): void
    {
        $manager = $this->app->make(WidgetManager::class);

        $widgets = [
            // Basic
            \AbdurRahaman\PageBuilder\Widgets\Basic\HeadingWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\TextEditorWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\ImageWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\VideoWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\ButtonWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\IconWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\DividerWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\SpacerWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\HtmlWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\ImageBoxWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Basic\IconBoxWidget::class,

            // Layout
            \AbdurRahaman\PageBuilder\Widgets\Layout\ContainerWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Layout\SectionWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Layout\InnerContainerWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Layout\ColumnsWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Layout\GridWidget::class,

            // Advanced
            \AbdurRahaman\PageBuilder\Widgets\Advanced\AccordionWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\TabsWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\ToggleWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\CounterWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\ProgressBarWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\TestimonialsWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\PricingTableWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\TeamMemberWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\SocialIconsWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\GoogleMapWidget::class,
            \AbdurRahaman\PageBuilder\Widgets\Advanced\ContactFormWidget::class,
        ];

        foreach ($widgets as $widgetClass) {
            $manager->registerWidget($widgetClass);
        }
    }

    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \AbdurRahaman\PageBuilder\Console\ClearCacheCommand::class,
                \AbdurRahaman\PageBuilder\Console\ListPagesCommand::class,
                \AbdurRahaman\PageBuilder\Console\SeedDemoCommand::class,
            ]);
        }
    }
}


<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Tests;

use AbdurRahaman\PageBuilder\PageBuilderServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            PageBuilderServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        $app['config']->set('pagebuilder.enabled', true);
        $app['config']->set('pagebuilder.cache.enabled', false);
        $app['config']->set('pagebuilder.frontend.route', false);
        $app['config']->set('pagebuilder.route.middleware', ['web']);
        $app['config']->set('app.key', 'base64:2fl+Ktvkdm+RuGoxQb1bZq0ZQ0ZQ0ZQ0ZQ0ZQ0ZQ0ZQ=');
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    protected function createUser(array $attributes = [])
    {
        $id = \Illuminate\Support\Facades\DB::table('users')->insertGetId(array_merge([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ], $attributes));

        return new class($id) implements \Illuminate\Contracts\Auth\Authenticatable {
            public function __construct(public int $id) {}

            public function getAuthIdentifierName()
            {
                return 'id';
            }

            public function getAuthIdentifier()
            {
                return $this->id;
            }

            public function getAuthPassword()
            {
                return '';
            }

            public function getAuthPasswordName()
            {
                return 'password';
            }

            public function getRememberToken()
            {
                return null;
            }

            public function setRememberToken($value): void {}

            public function getRememberTokenName()
            {
                return '';
            }
        };
    }
}

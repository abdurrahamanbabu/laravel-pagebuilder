<?php

declare(strict_types=1);

if (! function_exists('pagebuilder_config')) {
    /**
     * Get a pagebuilder configuration value.
     */
    function pagebuilder_config(string $key, mixed $default = null): mixed
    {
        return config("pagebuilder.{$key}", $default);
    }
}

if (! function_exists('pagebuilder_asset')) {
    /**
     * Generate a public URL for a package asset.
     */
    function pagebuilder_asset(string $path): string
    {
        return asset('vendor/pagebuilder/' . ltrim($path, '/'));
    }
}

<?php

declare(strict_types=1);

use AbdurRahaman\PageBuilder\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Page Routes
|--------------------------------------------------------------------------
|
| These are optional and controlled by config('pagebuilder.frontend.route').
| The host application can disable them and register its own routes if needed.
|
*/

Route::get('/{slug}', [PageController::class, 'show'])
    ->name('pagebuilder.page.show')
    ->where('slug', '^[a-z0-9]+(?:-[a-z0-9]+)*$');

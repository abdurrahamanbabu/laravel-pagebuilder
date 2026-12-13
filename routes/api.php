<?php

declare(strict_types=1);

use AbdurRahaman\PageBuilder\Http\Controllers\Api\PageApiController;
use Illuminate\Support\Facades\Route;

Route::get('pages', [PageApiController::class, 'index'])->name('pages.index');
Route::get('pages/{slug}', [PageApiController::class, 'show'])->name('pages.show');

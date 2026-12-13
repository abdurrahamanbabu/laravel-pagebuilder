<?php

declare (strict_types = 1);

use AbdurRahaman\PageBuilder\Http\Controllers\Admin\AssetController;
use AbdurRahaman\PageBuilder\Http\Controllers\Admin\EditorController;
use AbdurRahaman\PageBuilder\Http\Controllers\Admin\PageController;
use AbdurRahaman\PageBuilder\Http\Controllers\Admin\RevisionController;
use AbdurRahaman\PageBuilder\Http\Controllers\Admin\TemplateController;
use Illuminate\Support\Facades\Route;

// Pages
Route::middleware('auth')->group(function () {
    Route::get('pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::post('pages', [PageController::class, 'store'])->name('pages.store');
    Route::get('pages/{page}/edit', [EditorController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::delete('pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

    Route::post('pages/{page}/publish', [PageController::class, 'publish'])->name('pages.publish');
    Route::post('pages/{page}/unpublish', [PageController::class, 'unpublish'])->name('pages.unpublish');
    Route::post('pages/{page}/duplicate', [PageController::class, 'duplicate'])->name('pages.duplicate');

// Editor
    Route::post('pages/{page}/content', [EditorController::class, 'saveContent'])->name('pages.save-content');
    Route::get('pages/{page}/preview', [EditorController::class, 'preview'])->name('pages.preview');
    Route::post('pages/{page}/template', [TemplateController::class, 'storeFromPage'])->name('pages.save-template');

// Revisions
    Route::get('pages/{page}/revisions', [RevisionController::class, 'index'])->name('pages.revisions.index');
    Route::get('pages/{page}/revisions/{revision}', [RevisionController::class, 'show'])->name('pages.revisions.show');
    Route::post('pages/{page}/revisions/{revision}/restore', [RevisionController::class, 'restore'])->name('pages.revisions.restore');

// Templates
    Route::get('templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::post('templates', [TemplateController::class, 'store'])->name('templates.store');
    Route::get('templates/{template}', [TemplateController::class, 'show'])->name('templates.show');
    Route::delete('templates/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');
    Route::post('templates/{template}/duplicate', [TemplateController::class, 'duplicate'])->name('templates.duplicate');

// Assets
    Route::post('assets/upload', [AssetController::class, 'upload'])->name('assets.upload');
    Route::delete('assets', [AssetController::class, 'destroy'])->name('assets.destroy');

// Import / Export
    Route::get('pages/{page}/export', [\AbdurRahaman\PageBuilder\Http\Controllers\Admin\ImportExportController::class, 'export'])->name('pages.export');
    Route::post('pages/import', [\AbdurRahaman\PageBuilder\Http\Controllers\Admin\ImportExportController::class, 'import'])->name('pages.import');

});

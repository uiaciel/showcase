<?php

use Illuminate\Support\Facades\Route;
use Uiaciel\Showcase\Http\Controllers\ShowcaseController;
use Uiaciel\Showcase\Http\Controllers\AdminShowcaseController;
use Uiaciel\Showcase\Http\Livewire\ShowcaseGrid;
use Uiaciel\Showcase\Http\Livewire\AdminShowcaseManager;
use Uiaciel\Showcase\Middleware\ResolveShowcaseSite;
use Uiaciel\Showcase\Middleware\ShowcaseSiteMiddleware;
use Uiaciel\Showcase\Middleware\ShowcaseThemeMiddleware;

$prefix = config('showcase.route_prefix', 'demo');

// Frontend showcase routes
Route::prefix($prefix)->middleware(['web', ShowcaseThemeMiddleware::class])->group(function () {
    // Showcase grid - daftar semua demo sites
    Route::get('/', ShowcaseGrid::class)->name('showcase.index');

    // Showcase detail - website spesifik berdasarkan slug
    Route::get('{slug}', [ShowcaseController::class, 'show'])->name('showcase.show');

});

// Admin showcase routes
Route::middleware(['web', 'auth'])->prefix('admin/showcase')->name('admin.showcase.')->group(function () {
    Route::get('/', AdminShowcaseManager::class)->name('index');
    Route::get('/create', [AdminShowcaseController::class, 'create'])->name('create');
    Route::post('/', [AdminShowcaseController::class, 'store'])->name('store');
    Route::get('/{setting}/edit', [AdminShowcaseController::class, 'edit'])->name('edit');
    Route::put('/{setting}', [AdminShowcaseController::class, 'update'])->name('update');
    Route::delete('/{setting}', [AdminShowcaseController::class, 'destroy'])->name('destroy');
});

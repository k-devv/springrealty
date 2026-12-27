<?php

use Illuminate\Support\Facades\Route;
use App\Admin\Http\Controllers\DevelopmentController;
use App\Admin\Http\Controllers\PropertyController;

// ══════════════════════════════════════════════════════════════
//  ADMIN PANEL — /admin/* (requires auth + admin middleware)
//  Completely separate from realestate frontend routes.
//  Deleting this file won't affect the main app at all.
// ══════════════════════════════════════════════════════════════

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Developments are the front door of the workspace; properties sit inside them.
    Route::redirect('/', '/admin/developments')->name('dashboard');

    Route::resource('properties', PropertyController::class)
        ->except(['show'])
        ->names('properties');

    Route::resource('developments', DevelopmentController::class)
        ->except(['show'])
        ->names('developments');
});

<?php

use Illuminate\Support\Facades\Route;
use Modules\Projects\Http\Controllers\ProjectController;

Route::middleware('web')->group(function () {
    Route::get('/community-projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/community-projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::middleware('auth')->group(function () {
        Route::get('/my-projects', [ProjectController::class, 'mine'])->name('projects.mine');
        Route::get('/my-projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/my-projects', [ProjectController::class, 'store'])->name('projects.store');
    });
});

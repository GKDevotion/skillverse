<?php

use Illuminate\Support\Facades\Route;
use Modules\Projects\Http\Controllers\AdminProjectReviewController;

Route::middleware(['web', 'auth'])->prefix('admin/project-reviews')->name('admin.project-reviews.')->group(function () {
    Route::get('/', [AdminProjectReviewController::class, 'index'])->name('index');
    Route::patch('/{project}', [AdminProjectReviewController::class, 'update'])->name('update');
});

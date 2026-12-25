<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusWeeklyReview\Http\Controllers\FocusWeeklyReviewController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-focus-weekly-review', [FocusWeeklyReviewController::class, 'index'])
        ->name('focus-weekly-review.index');
});

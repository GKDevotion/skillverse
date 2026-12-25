<?php

use Illuminate\Support\Facades\Route;
use Modules\DistractionPlanReviews\Http\Controllers\DistractionPlanReviewController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/my-distraction-plan-review', [DistractionPlanReviewController::class, 'index'])
        ->name('distraction-plan-review.index');
});

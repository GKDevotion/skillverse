<?php

use App\Http\Controllers\CourseLearningMilestoneCompletionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-learning-milestone-completion-reviews')
    ->name('sv.p753.')
    ->group(function () {
        Route::get('/', [CourseLearningMilestoneCompletionReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseLearningMilestoneCompletionReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseLearningMilestoneCompletionReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseLearningMilestoneCompletionReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseLearningMilestoneCompletionReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseLearningMilestoneCompletionReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseLearningMilestoneCompletionReviewsController::class, 'destroy'])->name('destroy');
    });

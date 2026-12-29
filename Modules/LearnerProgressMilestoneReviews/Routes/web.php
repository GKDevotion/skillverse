<?php

use App\Http\Controllers\LearnerProgressMilestoneReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-progress-milestone-reviews')
    ->name('sv.p522.')
    ->group(function () {
        Route::get('/', [LearnerProgressMilestoneReviewController::class, 'index'])->name('index');
        Route::get('/create', [LearnerProgressMilestoneReviewController::class, 'create'])->name('create');
        Route::post('/', [LearnerProgressMilestoneReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerProgressMilestoneReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerProgressMilestoneReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerProgressMilestoneReviewController::class, 'destroy'])->name('destroy');
    });

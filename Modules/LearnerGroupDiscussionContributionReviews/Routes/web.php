<?php
use App\Http\Controllers\LearnerGroupDiscussionContributionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-group-discussion-contribution-reviews')
    ->name('learner-group-discussion-contribution-reviews.')
    ->group(function () {
        Route::get('/', [LearnerGroupDiscussionContributionReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerGroupDiscussionContributionReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerGroupDiscussionContributionReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerGroupDiscussionContributionReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerGroupDiscussionContributionReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerGroupDiscussionContributionReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerGroupDiscussionContributionReviewsController::class, 'destroy'])->name('destroy');
    });

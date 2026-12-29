<?php
use App\Http\Controllers\LearnerPracticeFeedbackImplementationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-practice-feedback-implementation-reviews')
    ->name('learner-practice-feedback-implementation-reviews.')
    ->group(function () {
        Route::get('/', [LearnerPracticeFeedbackImplementationReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPracticeFeedbackImplementationReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPracticeFeedbackImplementationReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPracticeFeedbackImplementationReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPracticeFeedbackImplementationReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPracticeFeedbackImplementationReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPracticeFeedbackImplementationReviewsController::class, 'destroy'])->name('destroy');
    });

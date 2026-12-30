<?php

use App\Http\Controllers\CourseProfessionalPortfolioOutcomeVerificationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-professional-portfolio-outcome-verification-reviews')
    ->name('course-professional-portfolio-outcome-verification-reviews.')
    ->group(function () {
        Route::get('/', [CourseProfessionalPortfolioOutcomeVerificationReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseProfessionalPortfolioOutcomeVerificationReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseProfessionalPortfolioOutcomeVerificationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseProfessionalPortfolioOutcomeVerificationReviewController::class, 'show'])->name('show');
    });

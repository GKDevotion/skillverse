<?php

use App\Http\Controllers\LearningResourceResearchLiteracyDevelopmentReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learning-resource-research-literacy-development-reviews')->name('learning-resource-research-literacy-development-reviews.')->group(function () {
    Route::get('/', [LearningResourceResearchLiteracyDevelopmentReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceResearchLiteracyDevelopmentReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceResearchLiteracyDevelopmentReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceResearchLiteracyDevelopmentReviewsController::class, 'show'])->name('show');
});

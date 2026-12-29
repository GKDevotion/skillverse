<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningResourceGuidedApplicationReviewsController;

Route::middleware(['web', 'auth'])->prefix('learning-resource-guided-application-reviews')->name('sv.p728.')->group(function () {
    Route::get('/', [LearningResourceGuidedApplicationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourceGuidedApplicationReviewsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourceGuidedApplicationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourceGuidedApplicationReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningResourceGuidedApplicationReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourceGuidedApplicationReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourceGuidedApplicationReviewsController::class, 'destroy'])->name('destroy');
});

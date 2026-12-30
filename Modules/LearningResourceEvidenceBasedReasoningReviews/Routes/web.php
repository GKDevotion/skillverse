<?php

use App\Http\Controllers\LearningResourceEvidenceBasedReasoningReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learning-resource-evidence-based-reasoning-reviews')->name('learning-resource-evidence-based-reasoning-reviews.')->group(function () {
    Route::get('/', [LearningResourceEvidenceBasedReasoningReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearningResourceEvidenceBasedReasoningReviewsController::class,'create'])->name('create');
    Route::post('/', [LearningResourceEvidenceBasedReasoningReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearningResourceEvidenceBasedReasoningReviewsController::class,'show'])->name('show');
});

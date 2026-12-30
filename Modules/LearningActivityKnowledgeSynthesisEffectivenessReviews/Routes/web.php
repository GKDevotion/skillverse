<?php

use App\Http\Controllers\LearningActivityKnowledgeSynthesisEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learning-activity-knowledge-synthesis-effectiveness-reviews')->name('learning-activity-knowledge-synthesis-effectiveness-reviews.')->group(function () {
    Route::get('/', [LearningActivityKnowledgeSynthesisEffectivenessReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearningActivityKnowledgeSynthesisEffectivenessReviewsController::class,'create'])->name('create');
    Route::post('/', [LearningActivityKnowledgeSynthesisEffectivenessReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearningActivityKnowledgeSynthesisEffectivenessReviewsController::class,'show'])->name('show');
});

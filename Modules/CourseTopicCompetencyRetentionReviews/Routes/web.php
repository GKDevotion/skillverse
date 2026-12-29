<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseTopicCompetencyRetentionReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-topic-competency-retention-reviews')->name('sv.p730.')->group(function () {
    Route::get('/', [CourseTopicCompetencyRetentionReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseTopicCompetencyRetentionReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseTopicCompetencyRetentionReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseTopicCompetencyRetentionReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseTopicCompetencyRetentionReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseTopicCompetencyRetentionReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseTopicCompetencyRetentionReviewsController::class, 'destroy'])->name('destroy');
});

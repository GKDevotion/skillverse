<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseTopicKnowledgeApplicationReviewsController;

Route::middleware(['web', 'auth'])->prefix('course-topic-knowledge-application-reviews')->name('sv.p710.')->group(function () {
    Route::get('/', [CourseTopicKnowledgeApplicationReviewsController::class, 'index'])->name('index');
    Route::get('/create', [CourseTopicKnowledgeApplicationReviewsController::class, 'create'])->name('create');
    Route::post('/', [CourseTopicKnowledgeApplicationReviewsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseTopicKnowledgeApplicationReviewsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseTopicKnowledgeApplicationReviewsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseTopicKnowledgeApplicationReviewsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseTopicKnowledgeApplicationReviewsController::class, 'destroy'])->name('destroy');
});

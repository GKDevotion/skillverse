<?php

use App\Http\Controllers\CourseKnowledgeCheckReviewRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-knowledge-check-review-records')->name('sv.p479.')->group(function () {
    Route::get('/', [CourseKnowledgeCheckReviewRecordController::class, 'index'])->name('index');
    Route::get('/create', [CourseKnowledgeCheckReviewRecordController::class, 'create'])->name('create');
    Route::post('/', [CourseKnowledgeCheckReviewRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseKnowledgeCheckReviewRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseKnowledgeCheckReviewRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseKnowledgeCheckReviewRecordController::class, 'destroy'])->name('destroy');
});

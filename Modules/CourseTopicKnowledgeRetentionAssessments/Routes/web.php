<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseTopicKnowledgeRetentionAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('course-topic-knowledge-retention-assessments')->name('sv.p720.')->group(function () {
    Route::get('/', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseTopicKnowledgeRetentionAssessmentsController::class, 'destroy'])->name('destroy');
});

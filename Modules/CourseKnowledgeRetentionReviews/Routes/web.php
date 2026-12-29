<?php

use App\Http\Controllers\CourseKnowledgeRetentionReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-knowledge-retention-reviews')
    ->name('sv.p540.')
    ->group(function () {
        Route::get('/', [CourseKnowledgeRetentionReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseKnowledgeRetentionReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseKnowledgeRetentionReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseKnowledgeRetentionReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseKnowledgeRetentionReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseKnowledgeRetentionReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseKnowledgeRetentionReviewsController::class, 'destroy'])->name('destroy');
    });

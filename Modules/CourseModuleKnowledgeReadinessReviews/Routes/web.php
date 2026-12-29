<?php

use App\Http\Controllers\CourseModuleKnowledgeReadinessReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-knowledge-readiness-reviews')
    ->name('sv.p770.')
    ->group(function () {
        Route::get('/', [CourseModuleKnowledgeReadinessReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleKnowledgeReadinessReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleKnowledgeReadinessReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleKnowledgeReadinessReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseModuleKnowledgeReadinessReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseModuleKnowledgeReadinessReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseModuleKnowledgeReadinessReviewsController::class, 'destroy'])->name('destroy');
    });

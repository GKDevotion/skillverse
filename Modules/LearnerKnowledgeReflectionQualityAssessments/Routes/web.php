<?php

use App\Http\Controllers\LearnerKnowledgeReflectionQualityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-reflection-quality-assessments')
    ->name('sv.p746.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeReflectionQualityAssessmentsController::class, 'destroy'])->name('destroy');
    });

<?php

use App\Http\Controllers\LearnerKnowledgeSynthesisEffectivenessAssessmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-synthesis-effectiveness-assessments')
    ->name('sv.p691.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeSynthesisEffectivenessAssessmentController::class, 'destroy'])->name('destroy');
    });

<?php
use App\Http\Controllers\LearnerKnowledgeApplicationDepthAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-knowledge-application-depth-assessments')
    ->name('learner-knowledge-application-depth-assessments.')
    ->group(function () {
        Route::get('/', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerKnowledgeApplicationDepthAssessmentsController::class, 'destroy'])->name('destroy');
    });

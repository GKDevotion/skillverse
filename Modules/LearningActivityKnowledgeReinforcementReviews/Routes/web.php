<?php
use App\Http\Controllers\LearningActivityKnowledgeReinforcementReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-activity-knowledge-reinforcement-reviews')
    ->name('learning-activity-knowledge-reinforcement-reviews.')
    ->group(function () {
        Route::get('/', [LearningActivityKnowledgeReinforcementReviewsController::class, 'index'])->name('index');
        Route::get('/create', [LearningActivityKnowledgeReinforcementReviewsController::class, 'create'])->name('create');
        Route::post('/', [LearningActivityKnowledgeReinforcementReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningActivityKnowledgeReinforcementReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningActivityKnowledgeReinforcementReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningActivityKnowledgeReinforcementReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningActivityKnowledgeReinforcementReviewsController::class, 'destroy'])->name('destroy');
    });

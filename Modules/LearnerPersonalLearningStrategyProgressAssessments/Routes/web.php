<?php
use App\Http\Controllers\LearnerPersonalLearningStrategyProgressAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-personal-learning-strategy-progress-assessments')
    ->name('learner-personal-learning-strategy-progress-assessments.')
    ->group(function () {
        Route::get('/', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerPersonalLearningStrategyProgressAssessmentsController::class, 'destroy'])->name('destroy');
    });

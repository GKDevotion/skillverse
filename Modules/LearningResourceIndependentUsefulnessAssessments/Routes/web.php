<?php
use App\Http\Controllers\LearningResourceIndependentUsefulnessAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-resource-independent-usefulness-assessments')
    ->name('learning-resource-independent-usefulness-assessments.')
    ->group(function () {
        Route::get('/', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningResourceIndependentUsefulnessAssessmentsController::class, 'destroy'])->name('destroy');
    });

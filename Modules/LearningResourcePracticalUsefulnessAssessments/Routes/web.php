<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningResourcePracticalUsefulnessAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learning-resource-practical-usefulness-assessments')->name('sv.p698.')->group(function () {
    Route::get('/', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearningResourcePracticalUsefulnessAssessmentsController::class, 'destroy'])->name('destroy');
});

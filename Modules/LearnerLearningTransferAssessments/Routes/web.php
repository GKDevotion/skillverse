<?php

use App\Http\Controllers\LearnerLearningTransferAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('learner-learning-transfer-assessments')->name('sv.p606.')->group(function () {
    Route::get('/', [LearnerLearningTransferAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerLearningTransferAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerLearningTransferAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerLearningTransferAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerLearningTransferAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerLearningTransferAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerLearningTransferAssessmentsController::class, 'destroy'])->name('destroy');
});

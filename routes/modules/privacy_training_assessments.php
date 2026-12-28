<?php

use App\Http\Controllers\PrivacyTrainingAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-training-assessments')->name('privacy_training_assessments.')->group(function () {
    Route::get('/', [PrivacyTrainingAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyTrainingAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyTrainingAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyTrainingAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyTrainingAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyTrainingAssessmentsController::class, 'destroy'])->name('destroy');
});

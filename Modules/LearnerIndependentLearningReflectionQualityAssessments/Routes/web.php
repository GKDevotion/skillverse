<?php

use App\Http\Controllers\LearnerIndependentLearningReflectionQualityAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learner-independent-learning-reflection-quality-assessments')->name('learner-independent-learning-reflection-quality-assessments.')->group(function () {
    Route::get('/', [LearnerIndependentLearningReflectionQualityAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [LearnerIndependentLearningReflectionQualityAssessmentsController::class,'create'])->name('create');
    Route::post('/', [LearnerIndependentLearningReflectionQualityAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerIndependentLearningReflectionQualityAssessmentsController::class,'show'])->name('show');
});

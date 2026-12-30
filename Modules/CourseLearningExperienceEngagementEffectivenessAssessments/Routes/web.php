<?php

use App\Http\Controllers\CourseLearningExperienceEngagementEffectivenessAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('course-learning-experience-engagement-effectiveness-assessments')->name('course-learning-experience-engagement-effectiveness-assessments.')->group(function () {
    Route::get('/', [CourseLearningExperienceEngagementEffectivenessAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [CourseLearningExperienceEngagementEffectivenessAssessmentsController::class,'create'])->name('create');
    Route::post('/', [CourseLearningExperienceEngagementEffectivenessAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [CourseLearningExperienceEngagementEffectivenessAssessmentsController::class,'show'])->name('show');
});

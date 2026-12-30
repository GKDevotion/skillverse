<?php

use App\Http\Controllers\CourseLearningOutcomeDemonstratedCompetencyAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('course-learning-outcome-demonstrated-competency-assessments')->name('course-learning-outcome-demonstrated-competency-assessments.')->group(function () {
    Route::get('/', [CourseLearningOutcomeDemonstratedCompetencyAssessmentsController::class,'index'])->name('index');
    Route::get('/create', [CourseLearningOutcomeDemonstratedCompetencyAssessmentsController::class,'create'])->name('create');
    Route::post('/', [CourseLearningOutcomeDemonstratedCompetencyAssessmentsController::class,'store'])->name('store');
    Route::get('/{record}', [CourseLearningOutcomeDemonstratedCompetencyAssessmentsController::class,'show'])->name('show');
});

<?php

use App\Http\Controllers\CourseModuleWorkplaceCompetencyApplicationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('course-module-workplace-competency-application-reviews')->name('course-module-workplace-competency-application-reviews.')->group(function () {
    Route::get('/', [CourseModuleWorkplaceCompetencyApplicationReviewsController::class,'index'])->name('index');
    Route::get('/create', [CourseModuleWorkplaceCompetencyApplicationReviewsController::class,'create'])->name('create');
    Route::post('/', [CourseModuleWorkplaceCompetencyApplicationReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [CourseModuleWorkplaceCompetencyApplicationReviewsController::class,'show'])->name('show');
});

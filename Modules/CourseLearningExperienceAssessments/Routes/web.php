<?php

use App\Http\Controllers\CourseLearningExperienceAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-learning-experience-assessments')->name('sv.p610.')->group(function () {
    Route::get('/', [CourseLearningExperienceAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLearningExperienceAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseLearningExperienceAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLearningExperienceAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseLearningExperienceAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseLearningExperienceAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseLearningExperienceAssessmentsController::class, 'destroy'])->name('destroy');
});

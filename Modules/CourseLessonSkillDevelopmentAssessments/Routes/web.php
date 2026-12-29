<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseLessonSkillDevelopmentAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('course-lesson-skill-development-assessments')->name('sv.p723.')->group(function () {
    Route::get('/', [CourseLessonSkillDevelopmentAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseLessonSkillDevelopmentAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseLessonSkillDevelopmentAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseLessonSkillDevelopmentAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [CourseLessonSkillDevelopmentAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseLessonSkillDevelopmentAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseLessonSkillDevelopmentAssessmentsController::class, 'destroy'])->name('destroy');
});

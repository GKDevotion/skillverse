<?php

use App\Http\Controllers\CourseModuleRealWorldSkillTransferAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-module-real-world-skill-transfer-assessments')->name('course-module-real-world-skill-transfer-assessments.')->group(function () {
    Route::get('/', [CourseModuleRealWorldSkillTransferAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [CourseModuleRealWorldSkillTransferAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [CourseModuleRealWorldSkillTransferAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [CourseModuleRealWorldSkillTransferAssessmentsController::class, 'show'])->name('show');
});

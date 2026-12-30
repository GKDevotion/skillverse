<?php

use App\Http\Controllers\CourseModuleVocationalCompetencyEvidenceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-vocational-competency-evidence-reviews')
    ->name('course-module-vocational-competency-evidence-reviews.')
    ->group(function () {
        Route::get('/', [CourseModuleVocationalCompetencyEvidenceReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleVocationalCompetencyEvidenceReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleVocationalCompetencyEvidenceReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleVocationalCompetencyEvidenceReviewController::class, 'show'])->name('show');
    });

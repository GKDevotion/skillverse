<?php

use App\Http\Controllers\CourseModuleAppliedCompetencyAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-applied-competency-assessments')
    ->name('sv.p750.')
    ->group(function () {
        Route::get('/', [CourseModuleAppliedCompetencyAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleAppliedCompetencyAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleAppliedCompetencyAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleAppliedCompetencyAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseModuleAppliedCompetencyAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseModuleAppliedCompetencyAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseModuleAppliedCompetencyAssessmentsController::class, 'destroy'])->name('destroy');
    });

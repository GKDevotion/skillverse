<?php
use App\Http\Controllers\CourseModulePracticalCompetencyReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-practical-competency-reviews')
    ->name('course-module-practical-competency-reviews.')
    ->group(function () {
        Route::get('/', [CourseModulePracticalCompetencyReviewsController::class, 'index'])->name('index');
        Route::get('/create', [CourseModulePracticalCompetencyReviewsController::class, 'create'])->name('create');
        Route::post('/', [CourseModulePracticalCompetencyReviewsController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModulePracticalCompetencyReviewsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseModulePracticalCompetencyReviewsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseModulePracticalCompetencyReviewsController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseModulePracticalCompetencyReviewsController::class, 'destroy'])->name('destroy');
    });

<?php

use App\Http\Controllers\CourseTopicCompetencyApplicationReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-topic-competency-application-reviews')
    ->name('sv.p690.')
    ->group(function () {
        Route::get('/', [CourseTopicCompetencyApplicationReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseTopicCompetencyApplicationReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseTopicCompetencyApplicationReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseTopicCompetencyApplicationReviewController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [CourseTopicCompetencyApplicationReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseTopicCompetencyApplicationReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseTopicCompetencyApplicationReviewController::class, 'destroy'])->name('destroy');
    });

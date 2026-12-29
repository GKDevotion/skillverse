<?php

use App\Http\Controllers\CourseImprovementActionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-improvement-action-reviews')
    ->name('sv.p530.')
    ->group(function () {
        Route::get('/', [CourseImprovementActionReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseImprovementActionReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseImprovementActionReviewController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseImprovementActionReviewController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseImprovementActionReviewController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseImprovementActionReviewController::class, 'destroy'])->name('destroy');
    });

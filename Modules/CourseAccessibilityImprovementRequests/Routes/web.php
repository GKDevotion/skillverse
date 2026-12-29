<?php

use App\Http\Controllers\CourseAccessibilityImprovementRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-accessibility-improvement-requests')->name('sv.p497.')->group(function () {
    Route::get('/', [CourseAccessibilityImprovementRequestController::class, 'index'])->name('index');
    Route::get('/create', [CourseAccessibilityImprovementRequestController::class, 'create'])->name('create');
    Route::post('/', [CourseAccessibilityImprovementRequestController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseAccessibilityImprovementRequestController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseAccessibilityImprovementRequestController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseAccessibilityImprovementRequestController::class, 'destroy'])->name('destroy');
});

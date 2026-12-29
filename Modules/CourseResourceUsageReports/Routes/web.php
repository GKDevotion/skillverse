<?php

use App\Http\Controllers\CourseResourceUsageReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-resource-usage-reports')
    ->name('sv.p523.')
    ->group(function () {
        Route::get('/', [CourseResourceUsageReportController::class, 'index'])->name('index');
        Route::get('/create', [CourseResourceUsageReportController::class, 'create'])->name('create');
        Route::post('/', [CourseResourceUsageReportController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseResourceUsageReportController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseResourceUsageReportController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseResourceUsageReportController::class, 'destroy'])->name('destroy');
    });

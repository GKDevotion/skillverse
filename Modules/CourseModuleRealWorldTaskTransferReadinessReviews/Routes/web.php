<?php

use App\Http\Controllers\CourseModuleRealWorldTaskTransferReadinessReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-module-real-world-task-transfer-readiness-reviews')
    ->name('course-module-real-world-task-transfer-readiness-reviews.')
    ->group(function () {
        Route::get('/', [CourseModuleRealWorldTaskTransferReadinessReviewController::class, 'index'])->name('index');
        Route::get('/create', [CourseModuleRealWorldTaskTransferReadinessReviewController::class, 'create'])->name('create');
        Route::post('/', [CourseModuleRealWorldTaskTransferReadinessReviewController::class, 'store'])->name('store');
        Route::get('/{record}', [CourseModuleRealWorldTaskTransferReadinessReviewController::class, 'show'])->name('show');
    });

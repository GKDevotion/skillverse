<?php

use App\Http\Controllers\CourseFeedbackResolutionRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-feedback-resolution-records')
    ->name('sv.p495.')
    ->group(function () {
        Route::get('/', [CourseFeedbackResolutionRecordController::class, 'index'])->name('index');
        Route::get('/create', [CourseFeedbackResolutionRecordController::class, 'create'])->name('create');
        Route::post('/', [CourseFeedbackResolutionRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseFeedbackResolutionRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseFeedbackResolutionRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseFeedbackResolutionRecordController::class, 'destroy'])->name('destroy');
    });

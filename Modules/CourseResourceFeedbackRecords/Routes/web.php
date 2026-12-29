<?php

use App\Http\Controllers\CourseResourceFeedbackRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-resource-feedback-records')
    ->name('sv.p489.')
    ->group(function () {
        Route::get('/', [CourseResourceFeedbackRecordController::class, 'index'])->name('index');
        Route::get('/create', [CourseResourceFeedbackRecordController::class, 'create'])->name('create');
        Route::post('/', [CourseResourceFeedbackRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseResourceFeedbackRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseResourceFeedbackRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseResourceFeedbackRecordController::class, 'destroy'])->name('destroy');
    });

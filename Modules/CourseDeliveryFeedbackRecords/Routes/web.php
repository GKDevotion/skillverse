<?php

use App\Http\Controllers\CourseDeliveryFeedbackRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-delivery-feedback-records')
    ->name('sv.p517.')
    ->group(function () {
        Route::get('/', [CourseDeliveryFeedbackRecordController::class, 'index'])->name('index');
        Route::get('/create', [CourseDeliveryFeedbackRecordController::class, 'create'])->name('create');
        Route::post('/', [CourseDeliveryFeedbackRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseDeliveryFeedbackRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseDeliveryFeedbackRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseDeliveryFeedbackRecordController::class, 'destroy'])->name('destroy');
    });

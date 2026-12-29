<?php

use App\Http\Controllers\CourseEngagementFollowUpRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('course-engagement-follow-up-records')->name('sv.p476.')->group(function () {
    Route::get('/', [CourseEngagementFollowUpRecordController::class, 'index'])->name('index');
    Route::get('/create', [CourseEngagementFollowUpRecordController::class, 'create'])->name('create');
    Route::post('/', [CourseEngagementFollowUpRecordController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [CourseEngagementFollowUpRecordController::class, 'edit'])->name('edit');
    Route::put('/{record}', [CourseEngagementFollowUpRecordController::class, 'update'])->name('update');
    Route::delete('/{record}', [CourseEngagementFollowUpRecordController::class, 'destroy'])->name('destroy');
});

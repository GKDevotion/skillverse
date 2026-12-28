<?php

use Illuminate\Support\Facades\Route;
use Modules\FocusZoneRetentionMilestoneClosureLessons\Http\Controllers\ClosureLessonController;

Route::middleware(['web', 'auth'])->prefix('my-focus-zone-retention-milestone-closure-lessons')->name('focus-zone.retention.milestone.closure-lessons.')->group(function () {
    Route::get('/', [ClosureLessonController::class, 'index'])->name('index');
    Route::post('/', [ClosureLessonController::class, 'store'])->name('store');
    Route::delete('/{closureLesson}', [ClosureLessonController::class, 'destroy'])->name('destroy');
});

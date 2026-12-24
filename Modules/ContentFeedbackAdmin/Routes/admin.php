<?php

use Illuminate\Support\Facades\Route;
use Modules\ContentFeedbackAdmin\Http\Controllers\ContentFeedbackAdminController;

Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/content-feedback', [ContentFeedbackAdminController::class, 'index'])->name('content-feedback.index');
    Route::patch('/content-feedback/{feedbackComment}', [ContentFeedbackAdminController::class, 'update'])->name('content-feedback.update');
});

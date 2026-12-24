<?php

use Illuminate\Support\Facades\Route;
use Modules\ContentFeedback\Http\Controllers\ContentFeedbackController;

Route::middleware('web')->prefix('content-feedback')->name('content-feedback.')->group(function () {
    Route::post('/vote', [ContentFeedbackController::class, 'vote'])->middleware('auth')->name('vote');
    Route::post('/comment', [ContentFeedbackController::class, 'comment'])->middleware('throttle:5,1')->name('comment');
});

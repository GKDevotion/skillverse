<?php

use App\Http\Controllers\LearningContentCorrectionRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-content-correction-requests', LearningContentCorrectionRequestController::class)
        ->parameters(['learning-content-correction-requests' => 'record'])
        ->names([
            'index' => 'learning_content_correction_requests.index',
            'create' => 'learning_content_correction_requests.create',
            'store' => 'learning_content_correction_requests.store',
            'show' => 'learning_content_correction_requests.show',
            'edit' => 'learning_content_correction_requests.edit',
            'update' => 'learning_content_correction_requests.update',
            'destroy' => 'learning_content_correction_requests.destroy',
        ])->except(['show']);
});

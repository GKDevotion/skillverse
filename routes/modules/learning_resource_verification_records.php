<?php

use App\Http\Controllers\LearningResourceVerificationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-resource-verification-records', LearningResourceVerificationRecordController::class)
        ->parameters(['learning-resource-verification-records' => 'record'])
        ->names([
            'index' => 'learning_resource_verification_records.index',
            'create' => 'learning_resource_verification_records.create',
            'store' => 'learning_resource_verification_records.store',
            'edit' => 'learning_resource_verification_records.edit',
            'update' => 'learning_resource_verification_records.update',
            'destroy' => 'learning_resource_verification_records.destroy',
        ])->except(['show']);
});

<?php

use App\Http\Controllers\LearningMediaRightsRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-media-rights-records', LearningMediaRightsRecordController::class)
        ->parameters(['learning-media-rights-records' => 'record'])
        ->names([
            'index' => 'learning_media_rights_records.index',
            'create' => 'learning_media_rights_records.create',
            'store' => 'learning_media_rights_records.store',
            'show' => 'learning_media_rights_records.show',
            'edit' => 'learning_media_rights_records.edit',
            'update' => 'learning_media_rights_records.update',
            'destroy' => 'learning_media_rights_records.destroy',
        ])->except(['show']);
});

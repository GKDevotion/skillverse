<?php

use App\Http\Controllers\LearningResourceAttributionRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-resource-attribution-records', LearningResourceAttributionRecordController::class)
        ->parameters(['learning-resource-attribution-records' => 'record'])
        ->names([
            'index' => 'learning_resource_attribution_records.index',
            'create' => 'learning_resource_attribution_records.create',
            'store' => 'learning_resource_attribution_records.store',
            'show' => 'learning_resource_attribution_records.show',
            'edit' => 'learning_resource_attribution_records.edit',
            'update' => 'learning_resource_attribution_records.update',
            'destroy' => 'learning_resource_attribution_records.destroy',
        ])->except(['show']);
});

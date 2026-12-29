<?php

use App\Http\Controllers\LearningResourceLinkCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-resource-link-checks', LearningResourceLinkCheckController::class)
        ->parameters(['learning-resource-link-checks' => 'record'])
        ->names([
            'index' => 'learning_resource_link_checks.index',
            'create' => 'learning_resource_link_checks.create',
            'store' => 'learning_resource_link_checks.store',
            'edit' => 'learning_resource_link_checks.edit',
            'update' => 'learning_resource_link_checks.update',
            'destroy' => 'learning_resource_link_checks.destroy',
        ])->except(['show']);
});

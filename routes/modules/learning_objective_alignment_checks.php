<?php

use App\Http\Controllers\LearningObjectiveAlignmentCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('learning-objective-alignment-checks', LearningObjectiveAlignmentCheckController::class)
        ->parameters(['learning-objective-alignment-checks' => 'record'])
        ->names([
            'index' => 'learning_objective_alignment_checks.index',
            'create' => 'learning_objective_alignment_checks.create',
            'store' => 'learning_objective_alignment_checks.store',
            'edit' => 'learning_objective_alignment_checks.edit',
            'update' => 'learning_objective_alignment_checks.update',
            'destroy' => 'learning_objective_alignment_checks.destroy',
        ])->except(['show']);
});

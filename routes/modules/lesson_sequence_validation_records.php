<?php

use App\Http\Controllers\LessonSequenceValidationRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('lesson-sequence-validation-records', LessonSequenceValidationRecordController::class)
        ->parameters(['lesson-sequence-validation-records' => 'record'])
        ->names([
            'index' => 'lesson_sequence_validation_records.index',
            'create' => 'lesson_sequence_validation_records.create',
            'store' => 'lesson_sequence_validation_records.store',
            'edit' => 'lesson_sequence_validation_records.edit',
            'update' => 'lesson_sequence_validation_records.update',
            'destroy' => 'lesson_sequence_validation_records.destroy',
        ])->except(['show']);
});

<?php

use App\Http\Controllers\InstructorContentSubmissionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('instructor-content-submissions', InstructorContentSubmissionController::class)
        ->parameters(['instructor-content-submissions' => 'record'])
        ->names([
            'index' => 'instructor_content_submissions.index',
            'create' => 'instructor_content_submissions.create',
            'store' => 'instructor_content_submissions.store',
            'edit' => 'instructor_content_submissions.edit',
            'update' => 'instructor_content_submissions.update',
            'destroy' => 'instructor_content_submissions.destroy',
        ])->except(['show']);
});

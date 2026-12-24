<?php
use Illuminate\Support\Facades\Route;
use Modules\LearnerSessionReport\Http\Controllers\LearnerSessionReportController;
Route::middleware(['web','auth'])->get('/my-session-report', [LearnerSessionReportController::class,'index'])
    ->name('learner.session-report');

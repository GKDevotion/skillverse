<?php
use Illuminate\Support\Facades\Route;
use Modules\LearnerSessionHistory\Http\Controllers\LearnerSessionHistoryController;
Route::middleware(['web','auth'])->get('/my-session-history', [LearnerSessionHistoryController::class,'index'])
    ->name('learner.session-history');

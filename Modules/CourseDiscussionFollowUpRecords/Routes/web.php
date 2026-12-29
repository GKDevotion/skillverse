<?php

use App\Http\Controllers\CourseDiscussionFollowUpRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('course-discussion-follow-up-records')
    ->name('sv.p492.')
    ->group(function () {
        Route::get('/', [CourseDiscussionFollowUpRecordController::class, 'index'])->name('index');
        Route::get('/create', [CourseDiscussionFollowUpRecordController::class, 'create'])->name('create');
        Route::post('/', [CourseDiscussionFollowUpRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [CourseDiscussionFollowUpRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [CourseDiscussionFollowUpRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourseDiscussionFollowUpRecordController::class, 'destroy'])->name('destroy');
    });

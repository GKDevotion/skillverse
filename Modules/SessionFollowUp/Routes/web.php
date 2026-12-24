<?php
use Illuminate\Support\Facades\Route;
use Modules\SessionFollowUp\Http\Controllers\SessionFollowUpController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/instructor/session-follow-up', [SessionFollowUpController::class,'instructorIndex'])->name('instructor.follow-up');
    Route::get('/instructor/session-follow-up/{booking}/create', [SessionFollowUpController::class,'create'])->whereNumber('booking')->name('instructor.follow-up.create');
    Route::post('/instructor/session-follow-up/{booking}', [SessionFollowUpController::class,'store'])->whereNumber('booking')->name('instructor.follow-up.store');
    Route::delete('/instructor/session-follow-up/{resource}', [SessionFollowUpController::class,'destroy'])->whereNumber('resource')->name('instructor.follow-up.destroy');
    Route::get('/my-session-resources', [SessionFollowUpController::class,'learnerIndex'])->name('learner.session-resources');
});

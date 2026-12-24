<?php
use Illuminate\Support\Facades\Route;
use Modules\SessionPreparation\Http\Controllers\SessionPreparationController;
Route::middleware(['web','auth'])->group(function () {
    Route::get('/instructor/session-preparation',[SessionPreparationController::class,'instructorIndex'])->name('instructor.session-preparation');
    Route::post('/instructor/session-preparation/{booking}',[SessionPreparationController::class,'store'])->whereNumber('booking')->name('instructor.session-preparation.store');
    Route::delete('/instructor/session-preparation/items/{item}',[SessionPreparationController::class,'destroy'])->whereNumber('item')->name('instructor.session-preparation.destroy');
    Route::get('/my-session-preparation',[SessionPreparationController::class,'learnerIndex'])->name('learner.session-preparation');
    Route::post('/my-session-preparation/{item}/complete',[SessionPreparationController::class,'complete'])->whereNumber('item')->name('learner.session-preparation.complete');
});

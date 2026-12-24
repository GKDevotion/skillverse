<?php
use Illuminate\Support\Facades\Route;
use Modules\InstructorTimeOff\Http\Controllers\InstructorTimeOffController;
Route::middleware(['web','auth'])->prefix('instructor')->group(function () {
    Route::get('/time-off', [InstructorTimeOffController::class,'index'])->name('instructor.time-off');
    Route::post('/time-off', [InstructorTimeOffController::class,'store'])->name('instructor.time-off.store');
    Route::delete('/time-off/{period}', [InstructorTimeOffController::class,'destroy'])->whereNumber('period')->name('instructor.time-off.destroy');
});

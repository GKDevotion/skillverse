<?php
use Illuminate\Support\Facades\Route;
use Modules\InstructorNotes\Http\Controllers\InstructorSessionNoteController;
Route::middleware(['web','auth'])->prefix('instructor')->group(function () {
    Route::get('/session-notes', [InstructorSessionNoteController::class,'index'])->name('instructor.notes');
    Route::get('/session-notes/{booking}/edit', [InstructorSessionNoteController::class,'edit'])->whereNumber('booking')->name('instructor.notes.edit');
    Route::post('/session-notes/{booking}', [InstructorSessionNoteController::class,'save'])->whereNumber('booking')->name('instructor.notes.save');
});

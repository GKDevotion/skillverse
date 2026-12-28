<?php

use App\Http\Controllers\PrivacyRequestLessonsLearnedController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-request-lessons-learned')->name('privacy_request_lessons_learned.')->group(function () {
    Route::get('/', [PrivacyRequestLessonsLearnedController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyRequestLessonsLearnedController::class, 'create'])->name('create');
    Route::post('/', [PrivacyRequestLessonsLearnedController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyRequestLessonsLearnedController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyRequestLessonsLearnedController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyRequestLessonsLearnedController::class, 'destroy'])->name('destroy');
});

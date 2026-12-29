<?php
use App\Http\Controllers\LearnerStudyHabitReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-study-habit-reviews')->name('sv.p624.')->group(function () {
    Route::get('/', [LearnerStudyHabitReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearnerStudyHabitReviewsController::class,'create'])->name('create');
    Route::post('/', [LearnerStudyHabitReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerStudyHabitReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [LearnerStudyHabitReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}', [LearnerStudyHabitReviewsController::class,'update'])->name('update');
    Route::delete('/{record}', [LearnerStudyHabitReviewsController::class,'destroy'])->name('destroy');
});

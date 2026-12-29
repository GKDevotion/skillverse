<?php
use App\Http\Controllers\LearnerPracticeEffectivenessReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-practice-effectiveness-reviews')->name('sv.p629.')->group(function () {
    Route::get('/',[LearnerPracticeEffectivenessReviewsController::class,'index'])->name('index');
    Route::get('/create',[LearnerPracticeEffectivenessReviewsController::class,'create'])->name('create');
    Route::post('/',[LearnerPracticeEffectivenessReviewsController::class,'store'])->name('store');
    Route::get('/{record}',[LearnerPracticeEffectivenessReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearnerPracticeEffectivenessReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearnerPracticeEffectivenessReviewsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearnerPracticeEffectivenessReviewsController::class,'destroy'])->name('destroy');
});

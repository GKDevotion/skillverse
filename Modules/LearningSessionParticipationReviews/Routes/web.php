<?php
use App\Http\Controllers\LearningSessionParticipationReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-session-participation-reviews')->name('sv.p635.')->group(function () {
    Route::get('/',[LearningSessionParticipationReviewsController::class,'index'])->name('index');
    Route::get('/create',[LearningSessionParticipationReviewsController::class,'create'])->name('create');
    Route::post('/',[LearningSessionParticipationReviewsController::class,'store'])->name('store');
    Route::get('/{record}',[LearningSessionParticipationReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit',[LearningSessionParticipationReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}',[LearningSessionParticipationReviewsController::class,'update'])->name('update');
    Route::delete('/{record}',[LearningSessionParticipationReviewsController::class,'destroy'])->name('destroy');
});

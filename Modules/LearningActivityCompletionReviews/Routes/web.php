<?php
use App\Http\Controllers\LearningActivityCompletionReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learning-activity-completion-reviews')->name('sv.p622.')->group(function () {
    Route::get('/', [LearningActivityCompletionReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearningActivityCompletionReviewsController::class,'create'])->name('create');
    Route::post('/', [LearningActivityCompletionReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearningActivityCompletionReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [LearningActivityCompletionReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}', [LearningActivityCompletionReviewsController::class,'update'])->name('update');
    Route::delete('/{record}', [LearningActivityCompletionReviewsController::class,'destroy'])->name('destroy');
});

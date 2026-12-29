<?php
use App\Http\Controllers\LearnerLearningApplicationReviewsController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('learner-learning-application-reviews')->name('sv.p616.')->group(function () {
    Route::get('/', [LearnerLearningApplicationReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearnerLearningApplicationReviewsController::class,'create'])->name('create');
    Route::post('/', [LearnerLearningApplicationReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerLearningApplicationReviewsController::class,'show'])->name('show');
    Route::get('/{record}/edit', [LearnerLearningApplicationReviewsController::class,'edit'])->name('edit');
    Route::put('/{record}', [LearnerLearningApplicationReviewsController::class,'update'])->name('update');
    Route::delete('/{record}', [LearnerLearningApplicationReviewsController::class,'destroy'])->name('destroy');
});

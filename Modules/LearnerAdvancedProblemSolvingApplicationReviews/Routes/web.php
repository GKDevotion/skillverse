<?php

use App\Http\Controllers\LearnerAdvancedProblemSolvingApplicationReviewsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth'])->prefix('learner-advanced-problem-solving-application-reviews')->name('learner-advanced-problem-solving-application-reviews.')->group(function () {
    Route::get('/', [LearnerAdvancedProblemSolvingApplicationReviewsController::class,'index'])->name('index');
    Route::get('/create', [LearnerAdvancedProblemSolvingApplicationReviewsController::class,'create'])->name('create');
    Route::post('/', [LearnerAdvancedProblemSolvingApplicationReviewsController::class,'store'])->name('store');
    Route::get('/{record}', [LearnerAdvancedProblemSolvingApplicationReviewsController::class,'show'])->name('show');
});

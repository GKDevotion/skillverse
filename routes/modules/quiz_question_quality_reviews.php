<?php

use App\Http\Controllers\QuizQuestionQualityReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('quiz-question-quality-reviews', QuizQuestionQualityReviewController::class)
        ->parameters(['quiz-question-quality-reviews' => 'record'])
        ->names([
            'index' => 'quiz_question_quality_reviews.index',
            'create' => 'quiz_question_quality_reviews.create',
            'store' => 'quiz_question_quality_reviews.store',
            'edit' => 'quiz_question_quality_reviews.edit',
            'update' => 'quiz_question_quality_reviews.update',
            'destroy' => 'quiz_question_quality_reviews.destroy',
        ])->except(['show']);
});

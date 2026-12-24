<?php

use Illuminate\Support\Facades\Route;
use Modules\Assessment\Http\Controllers\QuizController;

Route::middleware('auth')->group(function () {
    Route::get('/courses/{course:slug}/quizzes', [QuizController::class, 'index'])->name('assessment.index');
    Route::get('/quizzes/{quiz}/take', [QuizController::class, 'take'])->name('assessment.take');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('assessment.submit');
    Route::get('/quiz-attempts/{attempt}', [QuizController::class, 'result'])->name('assessment.result');
});

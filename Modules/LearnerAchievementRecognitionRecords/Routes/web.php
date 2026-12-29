<?php

use App\Http\Controllers\LearnerAchievementRecognitionRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learner-achievement-recognition-records')
    ->name('sv.p535.')
    ->group(function () {
        Route::get('/', [LearnerAchievementRecognitionRecordController::class, 'index'])->name('index');
        Route::get('/create', [LearnerAchievementRecognitionRecordController::class, 'create'])->name('create');
        Route::post('/', [LearnerAchievementRecognitionRecordController::class, 'store'])->name('store');
        Route::get('/{record}/edit', [LearnerAchievementRecognitionRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearnerAchievementRecognitionRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearnerAchievementRecognitionRecordController::class, 'destroy'])->name('destroy');
    });

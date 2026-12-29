<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearnerPracticeSkillTransferAssessmentsController;

Route::middleware(['web', 'auth'])->prefix('learner-practice-skill-transfer-assessments')->name('sv.p729.')->group(function () {
    Route::get('/', [LearnerPracticeSkillTransferAssessmentsController::class, 'index'])->name('index');
    Route::get('/create', [LearnerPracticeSkillTransferAssessmentsController::class, 'create'])->name('create');
    Route::post('/', [LearnerPracticeSkillTransferAssessmentsController::class, 'store'])->name('store');
    Route::get('/{record}', [LearnerPracticeSkillTransferAssessmentsController::class, 'show'])->name('show');
    Route::get('/{record}/edit', [LearnerPracticeSkillTransferAssessmentsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [LearnerPracticeSkillTransferAssessmentsController::class, 'update'])->name('update');
    Route::delete('/{record}', [LearnerPracticeSkillTransferAssessmentsController::class, 'destroy'])->name('destroy');
});

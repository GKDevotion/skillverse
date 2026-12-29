<?php
use App\Http\Controllers\LearningSessionSkillApplicationReadinessAssessmentsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])
    ->prefix('learning-session-skill-application-readiness-assessments')
    ->name('learning-session-skill-application-readiness-assessments.')
    ->group(function () {
        Route::get('/', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'index'])->name('index');
        Route::get('/create', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'create'])->name('create');
        Route::post('/', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'store'])->name('store');
        Route::get('/{record}', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'edit'])->name('edit');
        Route::put('/{record}', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'update'])->name('update');
        Route::delete('/{record}', [LearningSessionSkillApplicationReadinessAssessmentsController::class, 'destroy'])->name('destroy');
    });

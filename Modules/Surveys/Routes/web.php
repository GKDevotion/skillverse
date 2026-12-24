<?php

use Illuminate\Support\Facades\Route;
use Modules\Surveys\Http\Controllers\SurveyController;
use Modules\Surveys\Http\Controllers\SurveyAdminController;

Route::get('/surveys/{survey}', [SurveyController::class, 'show'])->name('surveys.show');
Route::post('/surveys/{survey}/responses', [SurveyController::class, 'submit'])->name('surveys.submit');
Route::middleware(['web', 'auth'])->prefix('admin/surveys')->name('admin.surveys.')->group(function () {
    Route::get('/', [SurveyAdminController::class, 'index'])->name('index');
    Route::post('/', [SurveyAdminController::class, 'store'])->name('store');
    Route::patch('/{survey}/toggle', [SurveyAdminController::class, 'toggle'])->name('toggle');
});

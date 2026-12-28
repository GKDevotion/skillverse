<?php
use App\Http\Controllers\PrivacyRequestQualityAssuranceSampleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-quality-assurance-samples', PrivacyRequestQualityAssuranceSampleController::class)->names('privacy.request.quality.assurance.samples');
});

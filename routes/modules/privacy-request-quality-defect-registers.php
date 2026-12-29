<?php
use App\Http\Controllers\PrivacyRequestQualityDefectRegisterController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-quality-defect-registers',PrivacyRequestQualityDefectRegisterController::class)->names('privacy.request.quality.defect.registers'); });

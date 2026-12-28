<?php
use App\Http\Controllers\PrivacyRequestRetentionComplianceCheckController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-retention-compliance-checks', PrivacyRequestRetentionComplianceCheckController::class)->names('privacy.request.retention.compliance.checks');
});

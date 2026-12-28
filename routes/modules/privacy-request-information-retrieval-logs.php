<?php

use App\Http\Controllers\PrivacyRequestInformationRetrievalLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-information-retrieval-logs', PrivacyRequestInformationRetrievalLogController::class)->names('privacy.request.information.retrieval.logs');
});

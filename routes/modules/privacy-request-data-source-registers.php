<?php
use App\Http\Controllers\PrivacyRequestDataSourceRegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('privacy-request-data-source-registers', PrivacyRequestDataSourceRegisterController::class)->names('privacy.request.data.source.registers');
});

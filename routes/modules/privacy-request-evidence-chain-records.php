<?php
use App\Http\Controllers\PrivacyRequestEvidenceChainRecordController;
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->group(function() { Route::resource('privacy-request-evidence-chain-records',PrivacyRequestEvidenceChainRecordController::class)->names('privacy.request.evidence.chain.records'); });

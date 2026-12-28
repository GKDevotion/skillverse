<?php

use App\Http\Controllers\PrivacyAuditEvidenceRequestsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('privacy-audit-evidence-requests')->name('privacy_audit_evidence_requests.')->group(function () {
    Route::get('/', [PrivacyAuditEvidenceRequestsController::class, 'index'])->name('index');
    Route::get('/create', [PrivacyAuditEvidenceRequestsController::class, 'create'])->name('create');
    Route::post('/', [PrivacyAuditEvidenceRequestsController::class, 'store'])->name('store');
    Route::get('/{record}/edit', [PrivacyAuditEvidenceRequestsController::class, 'edit'])->name('edit');
    Route::put('/{record}', [PrivacyAuditEvidenceRequestsController::class, 'update'])->name('update');
    Route::delete('/{record}', [PrivacyAuditEvidenceRequestsController::class, 'destroy'])->name('destroy');
});

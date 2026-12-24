<?php

namespace Modules\ConsentWithdrawal\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Privacy\Models\PrivacyConsentEvent;

class ConsentWithdrawalController extends Controller
{
    public function store(Request $request)
    {
        PrivacyConsentEvent::create([
            'user_id' => $request->user()->id,
            'consent_version' => config('skillverse.consent_version', '1.0'),
            'essential' => true,
            'analytics' => false,
            'advertising' => false,
            'personalization' => false,
            'source' => 'account_withdrawal',
            'consented_at' => now(),
            'withdrawn_at' => now(),
        ]);

        return back()->with('success', 'Optional account-level consent choices have been withdrawn.');
    }
}

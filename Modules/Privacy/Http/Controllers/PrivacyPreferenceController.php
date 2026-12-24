<?php

namespace Modules\Privacy\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Privacy\Models\PrivacyConsentEvent;

class PrivacyPreferenceController extends Controller
{
    public function index(Request $request)
    {
        $latest = PrivacyConsentEvent::where('user_id', $request->user()->id)
            ->latest('id')->first();

        return view('privacy::preferences', compact('latest'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'analytics' => ['sometimes', 'boolean'],
            'advertising' => ['sometimes', 'boolean'],
            'personalization' => ['sometimes', 'boolean'],
        ]);

        PrivacyConsentEvent::create([
            'user_id' => $request->user()->id,
            'consent_version' => config('skillverse.consent_version', '1.0'),
            'essential' => true,
            'analytics' => (bool) ($data['analytics'] ?? false),
            'advertising' => (bool) ($data['advertising'] ?? false),
            'personalization' => (bool) ($data['personalization'] ?? false),
            'source' => 'account_preferences',
            'consented_at' => now(),
        ]);

        return redirect()->route('privacy.preferences')
            ->with('success', 'Your privacy preferences have been saved.');
    }
}

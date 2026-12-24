<?php

namespace Modules\PrivacyRequests\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\PrivacyRequests\Models\PrivacyRequest;

class PrivacyRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = PrivacyRequest::where('user_id', $request->user()->id)
            ->latest()->paginate(15);

        return view('privacyrequests::index', compact('requests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'request_type' => ['required', Rule::in(['access', 'correction', 'deletion', 'withdraw_consent', 'other'])],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        PrivacyRequest::create([
            'user_id' => $request->user()->id,
            'request_type' => $data['request_type'],
            'details' => $data['details'] ?? null,
        ]);

        return redirect()->route('privacy.requests.index')
            ->with('success', 'Your privacy request has been submitted for review.');
    }
}

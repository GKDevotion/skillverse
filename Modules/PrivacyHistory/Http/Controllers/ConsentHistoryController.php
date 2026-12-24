<?php

namespace Modules\PrivacyHistory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Privacy\Models\PrivacyConsentEvent;

class ConsentHistoryController extends Controller
{
    public function index(Request $request)
    {
        $events = PrivacyConsentEvent::query()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->paginate(20);

        return view('privacyhistory::index', compact('events'));
    }
}

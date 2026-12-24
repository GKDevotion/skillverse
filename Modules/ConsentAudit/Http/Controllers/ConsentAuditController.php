<?php

namespace Modules\ConsentAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Privacy\Models\PrivacyConsentEvent;

class ConsentAuditController extends Controller
{
    public function index(Request $request)
    {
        $query = PrivacyConsentEvent::query()->latest('id');

        if ($request->filled('user_id') && ctype_digit((string) $request->input('user_id'))) {
            $query->where('user_id', (int) $request->input('user_id'));
        }

        if ($request->filled('purpose')) {
            $purpose = $request->input('purpose');
            if (in_array($purpose, ['analytics', 'advertising', 'personalization'], true)) {
                $query->where($purpose, true);
            }
        }

        $events = $query->paginate(30)->withQueryString();

        return view('consentaudit::index', compact('events'));
    }
}

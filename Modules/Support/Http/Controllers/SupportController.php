<?php

namespace Modules\Support\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Support\Models\SupportRequest;

class SupportController extends Controller
{
    public function create()
    {
        return view('support::create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_email' => [Rule::requiredIf(!$request->user()), 'nullable', 'email', 'max:191'],
            'subject' => ['required', 'string', 'max:191'],
            'category' => ['required', Rule::in(['general', 'account', 'learning', 'billing', 'technical', 'safety'])],
            'message' => ['required', 'string', 'min:20', 'max:10000'],
        ]);

        SupportRequest::create([
            ...$data,
            'user_id' => $request->user()?->id,
            'status' => 'open',
            'priority' => 'normal',
        ]);

        return redirect()->route('support.create')->with('success', 'Your support request has been submitted.');
    }
}

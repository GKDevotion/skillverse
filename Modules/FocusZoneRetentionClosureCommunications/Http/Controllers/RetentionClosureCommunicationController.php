<?php

namespace App\Http\Controllers;

use App\Models\RetentionClosureCommunication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetentionClosureCommunicationController extends Controller
{
    public function index()
    {
        $items = RetentionClosureCommunication::where('user_id', Auth::id())
            ->latest()->paginate(15);

        return view('focus-zone-retention-closure-communications.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['nullable', 'integer', 'min:1'],
            'subject' => ['required', 'string', 'max:180'],
            'audience' => ['nullable', 'string', 'max:160'],
            'channel' => ['required', Rule::in(['email', 'meeting', 'message', 'announcement', 'other'])],
            'communication_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['planned', 'recorded', 'follow_up_needed', 'closed'])],
            'summary' => ['nullable', 'string', 'max:5000'],
            'follow_up_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $data['user_id'] = Auth::id();
        RetentionClosureCommunication::create($data);

        return redirect()->route('focus-zone-retention-closure-communications.index')
            ->with('success', 'Closure communication record added.');
    }

    public function update(Request $request, RetentionClosureCommunication $communication)
    {
        abort_unless($communication->user_id === Auth::id(), 404);

        $data = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'audience' => ['nullable', 'string', 'max:160'],
            'channel' => ['required', Rule::in(['email', 'meeting', 'message', 'announcement', 'other'])],
            'communication_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['planned', 'recorded', 'follow_up_needed', 'closed'])],
            'summary' => ['nullable', 'string', 'max:5000'],
            'follow_up_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $communication->update($data);

        return back()->with('success', 'Closure communication record updated.');
    }

    public function destroy(RetentionClosureCommunication $communication)
    {
        abort_unless($communication->user_id === Auth::id(), 404);
        $communication->delete();

        return back()->with('success', 'Closure communication record deleted.');
    }
}

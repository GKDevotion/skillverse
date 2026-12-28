<?php

namespace Modules\FocusZoneRetentionMilestoneReopenRequests\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\FocusZoneRetentionMilestoneReopenRequests\Models\ReopenRequest;

class ReopenRequestController extends Controller
{
    public function index()
    {
        $records = ReopenRequest::where('user_id', Auth::id())->latest()->paginate(15);
        return view('focus-zone-retention-milestone-reopen-requests.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:180'],
            'reopen_reason' => ['required', 'string', 'max:5000'],
            'required_follow_up' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
        ]);
        $data['user_id'] = Auth::id();
        ReopenRequest::create($data);
        return back()->with('success', 'Milestone reopen request recorded.');
    }

    public function update(Request $request, ReopenRequest $reopenRequest)
    {
        abort_unless($reopenRequest->user_id === Auth::id(), 403);
        $data = $request->validate([
            'status' => ['required', 'in:requested,under_review,approved,rejected,completed'],
            'decision_note' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['decision_at'] = in_array($data['status'], ['approved', 'rejected', 'completed'], true) ? now() : null;
        $reopenRequest->update($data);
        return back()->with('success', 'Reopen request updated.');
    }
}

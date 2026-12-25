<?php

namespace Modules\FocusZoneStatementDisputeReopenRequests\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneStatementDisputeReopenRequests\Models\StatementDisputeReopenRequest;

class StatementDisputeReopenRequestController extends Controller
{
    public function index()
    {
        $requests = StatementDisputeReopenRequest::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('focus-zone-dispute-reopen-requests.index', compact('requests'));
    }

    public function store(Request $request, StatementDispute $case)
    {
        abort_unless((int) $case->user_id === (int) auth()->id(), 404);
        abort_unless(in_array($case->status, ['resolved', 'closed'], true), 422, 'Only resolved or closed cases can be considered for reopening.');

        $data = $request->validate([
            'request_reason' => ['required', Rule::in(['new_evidence', 'issue_not_resolved', 'incorrect_resolution', 'other'])],
            'details' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        $alreadyPending = StatementDisputeReopenRequest::query()
            ->where('user_id', auth()->id())
            ->where('dispute_id', $case->id)
            ->where('status', 'pending')
            ->exists();

        if ($alreadyPending) {
            return back()->withErrors(['request' => 'A pending reopen request already exists for this case.']);
        }

        StatementDisputeReopenRequest::create([
            'user_id' => auth()->id(),
            'dispute_id' => $case->id,
            ...$data,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Reopen request recorded. The case status has not been changed.');
    }

    public function decide(Request $request, StatementDisputeReopenRequest $reopenRequest)
    {
        abort_unless((int) $reopenRequest->user_id === (int) auth()->id(), 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'rejected'])],
            'decision_note' => ['nullable', 'string', 'max:2000'],
        ]);

        abort_unless($reopenRequest->status === 'pending', 422, 'This request has already been decided.');

        DB::transaction(function () use ($reopenRequest, $data) {
            $reopenRequest->update([
                'status' => $data['status'],
                'decision_note' => $data['decision_note'] ?? null,
                'decided_at' => now(),
            ]);

            if ($data['status'] === 'accepted') {
                $case = StatementDispute::query()
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->findOrFail($reopenRequest->dispute_id);

                if (in_array($case->status, ['resolved', 'closed'], true)) {
                    $case->update(['status' => 'under_review']);
                }
            }
        });

        return back()->with('success', 'Reopen request decision saved.');
    }
}

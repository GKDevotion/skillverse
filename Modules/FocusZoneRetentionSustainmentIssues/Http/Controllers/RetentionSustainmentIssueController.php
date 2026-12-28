<?php

namespace App\Http\Controllers;

use App\Models\RetentionSustainmentIssue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetentionSustainmentIssueController extends Controller
{
    public function index()
    {
        $items = RetentionSustainmentIssue::where('user_id', Auth::id())
            ->orderByRaw("CASE WHEN issue_status = 'resolved' THEN 1 ELSE 0 END")
            ->orderBy('target_resolution_date')->paginate(15);

        return view('focus-zone-retention-sustainment-issues.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['nullable', 'integer', 'min:1'],
            'issue_title' => ['required', 'string', 'max:180'],
            'severity' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'issue_status' => ['required', Rule::in(['open', 'mitigating', 'resolved', 'accepted'])],
            'identified_on' => ['nullable', 'date'],
            'target_resolution_date' => ['nullable', 'date'],
            'impact_description' => ['nullable', 'string', 'max:4000'],
            'mitigation_plan' => ['nullable', 'string', 'max:4000'],
            'resolution_note' => ['nullable', 'string', 'max:4000'],
        ]);

        $data['user_id'] = Auth::id();
        RetentionSustainmentIssue::create($data);

        return back()->with('success', 'Sustainment issue recorded.');
    }

    public function update(Request $request, RetentionSustainmentIssue $issue)
    {
        abort_unless($issue->user_id === Auth::id(), 404);

        $data = $request->validate([
            'issue_title' => ['required', 'string', 'max:180'],
            'severity' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'issue_status' => ['required', Rule::in(['open', 'mitigating', 'resolved', 'accepted'])],
            'identified_on' => ['nullable', 'date'],
            'target_resolution_date' => ['nullable', 'date'],
            'impact_description' => ['nullable', 'string', 'max:4000'],
            'mitigation_plan' => ['nullable', 'string', 'max:4000'],
            'resolution_note' => ['nullable', 'string', 'max:4000'],
        ]);

        $issue->update($data);

        return back()->with('success', 'Sustainment issue updated.');
    }

    public function destroy(RetentionSustainmentIssue $issue)
    {
        abort_unless($issue->user_id === Auth::id(), 404);
        $issue->delete();

        return back()->with('success', 'Sustainment issue deleted.');
    }
}

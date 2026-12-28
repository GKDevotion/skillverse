<?php

namespace App\Http\Controllers;

use App\Models\RetentionPostClosureFollowup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetentionPostClosureFollowupController extends Controller
{
    public function index()
    {
        $items = RetentionPostClosureFollowup::where('user_id', Auth::id())
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->orderBy('due_date')->paginate(15);

        return view('focus-zone-retention-post-closure-followups.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['nullable', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:180'],
            'purpose' => ['nullable', 'string', 'max:4000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'status' => ['required', Rule::in(['open', 'in_progress', 'completed', 'cancelled'])],
            'outcome_note' => ['nullable', 'string', 'max:4000'],
        ]);

        $data['user_id'] = Auth::id();
        if ($data['status'] === 'completed') {
            $data['completed_at'] = now()->toDateString();
        }
        RetentionPostClosureFollowup::create($data);

        return back()->with('success', 'Post-closure follow-up added.');
    }

    public function update(Request $request, RetentionPostClosureFollowup $followup)
    {
        abort_unless($followup->user_id === Auth::id(), 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'purpose' => ['nullable', 'string', 'max:4000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'status' => ['required', Rule::in(['open', 'in_progress', 'completed', 'cancelled'])],
            'outcome_note' => ['nullable', 'string', 'max:4000'],
        ]);

        $data['completed_at'] = $data['status'] === 'completed'
            ? ($followup->completed_at ?: now()->toDateString())
            : null;
        $followup->update($data);

        return back()->with('success', 'Follow-up updated.');
    }

    public function destroy(RetentionPostClosureFollowup $followup)
    {
        abort_unless($followup->user_id === Auth::id(), 404);
        $followup->delete();

        return back()->with('success', 'Follow-up deleted.');
    }
}

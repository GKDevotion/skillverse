<?php

namespace Modules\FocusZoneRetentionReviewActions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionReviewActions\Models\RetentionReviewAction;

class RetentionReviewActionController extends Controller
{
    public function index(Request $request)
    {
        $actions = RetentionReviewAction::query()
            ->where('user_id', $request->user()->id)
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('due_on')
            ->latest('id')
            ->paginate(15);

        $archives = DB::table('focus_zone_dispute_archives')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')->limit(200)->get(['id']);

        return view('focus-zone-retention-review-actions.index', compact('actions', 'archives'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'archive_id' => ['required', 'integer'],
            'review_completion_id' => ['nullable', 'integer'],
            'action_title' => ['required', 'string', 'max:180'],
            'details' => ['nullable', 'string', 'max:5000'],
            'due_on' => ['nullable', 'date'],
        ]);

        $archive = DB::table('focus_zone_dispute_archives')
            ->where('id', $data['archive_id'])
            ->where('user_id', $request->user()->id)->first();

        abort_unless($archive, 404);

        if (!empty($data['review_completion_id'])) {
            $review = DB::table('focus_zone_retention_review_completions')
                ->where('id', $data['review_completion_id'])
                ->where('archive_id', $archive->id)
                ->where('user_id', $request->user()->id)->exists();
            abort_unless($review, 404);
        }

        RetentionReviewAction::create([
            ...$data,
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return redirect()->route('focus-zone-retention-review-actions.index')
            ->with('success', 'Follow-up action created.');
    }

    public function update(Request $request, RetentionReviewAction $action)
    {
        abort_unless($action->user_id === $request->user()->id, 404);
        $data = $request->validate([
            'action_title' => ['required', 'string', 'max:180'],
            'details' => ['nullable', 'string', 'max:5000'],
            'due_on' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,completed,cancelled'],
        ]);

        $data['completed_at'] = $data['status'] === 'completed' ? now() : null;
        $action->update($data);

        return back()->with('success', 'Action updated.');
    }

    public function destroy(Request $request, RetentionReviewAction $action)
    {
        abort_unless($action->user_id === $request->user()->id, 404);
        $action->delete();

        return back()->with('success', 'Action removed.');
    }
}

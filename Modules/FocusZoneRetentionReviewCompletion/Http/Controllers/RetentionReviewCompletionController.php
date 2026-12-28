<?php
namespace Modules\FocusZoneRetentionReviewCompletion\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionReviewCompletion\Models\RetentionReviewCompletion;
use Modules\FocusZoneRetentionReviewReminders\Models\RetentionReviewReminder;

class RetentionReviewCompletionController extends Controller
{
    public function index()
    {
        $reviews = RetentionReviewCompletion::where('user_id', auth()->id())
            ->latest('reviewed_on')->paginate(20);

        return view('focus-zone-retention-review-completion.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'archive_id' => ['required', 'integer', 'min:1'],
            'reviewed_on' => ['required', 'date'],
            'outcome' => ['required', 'in:retain,eligible_for_disposal,legal_review_required,update_policy'],
            'findings' => ['nullable', 'string', 'max:10000'],
            'next_review_on' => ['nullable', 'date', 'after_or_equal:reviewed_on'],
        ]);

        $archive = DB::table('focus_zone_dispute_archives')
            ->where('id', $data['archive_id'])->where('user_id', auth()->id())->first();
        abort_unless($archive, 404);

        $assignment = DB::table('focus_zone_dispute_retention_assignments')
            ->where('user_id', auth()->id())->where('archive_id', $archive->id)->first();

        $review = RetentionReviewCompletion::create([
            'user_id' => auth()->id(),
            'archive_id' => $archive->id,
            'assignment_id' => $assignment->id ?? null,
            'reviewed_on' => $data['reviewed_on'],
            'outcome' => $data['outcome'],
            'findings' => $data['findings'] ?? null,
            'next_review_on' => $data['next_review_on'] ?? null,
        ]);

        // Mark matching pending reminders complete; the review record remains the source of truth.
        RetentionReviewReminder::where('user_id', auth()->id())
            ->where('archive_id', $archive->id)
            ->where('status', 'pending')
            ->update(['status' => 'completed', 'recorded_at' => now()]);

        return redirect()->route('focus-zone.retention-review-completion.index')
            ->with('success', 'Retention review recorded.');
    }
}

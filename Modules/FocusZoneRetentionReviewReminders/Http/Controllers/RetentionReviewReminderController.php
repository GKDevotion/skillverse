<?php
namespace Modules\FocusZoneRetentionReviewReminders\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneRetentionReviewReminders\Models\RetentionReviewReminder;

class RetentionReviewReminderController extends Controller
{
    public function index()
    {
        $reminders = RetentionReviewReminder::where('user_id', auth()->id())
            ->latest('due_on')->paginate(20);

        return view('focus-zone-retention-reminders.index', compact('reminders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'archive_id' => ['required', 'integer', 'min:1'],
            'due_on' => ['required', 'date'],
            'reminder_type' => ['required', 'in:review_due,expiry_approaching,manual'],
            'note' => ['nullable', 'string', 'max:3000'],
        ]);

        $archive = \Illuminate\Support\Facades\DB::table('focus_zone_dispute_archives')
            ->where('id', $data['archive_id'])
            ->where('user_id', auth()->id())
            ->first();

        abort_unless($archive, 404);

        $assignment = \Illuminate\Support\Facades\DB::table('focus_zone_dispute_retention_assignments')
            ->where('user_id', auth()->id())
            ->where('archive_id', $archive->id)
            ->first();

        RetentionReviewReminder::create([
            'user_id' => auth()->id(),
            'archive_id' => $archive->id,
            'assignment_id' => $assignment->id ?? null,
            'reminder_type' => $data['reminder_type'],
            'due_on' => $data['due_on'],
            'status' => 'pending',
            'note' => $data['note'] ?? null,
        ]);

        return back()->with('success', 'Review reminder recorded.');
    }

    public function updateStatus(Request $request, RetentionReviewReminder $reminder)
    {
        abort_unless((int) $reminder->user_id === (int) auth()->id(), 404);

        $data = $request->validate([
            'status' => ['required', 'in:pending,completed,dismissed'],
            'note' => ['nullable', 'string', 'max:3000'],
        ]);

        $reminder->update([
            'status' => $data['status'],
            'recorded_at' => $data['status'] === 'completed' ? now() : $reminder->recorded_at,
            'note' => $data['note'] ?? $reminder->note,
        ]);

        return back()->with('success', 'Reminder status updated.');
    }
}

<?php

namespace Modules\FocusZoneRetentionActionReminders\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionActionReminders\Models\RetentionActionReminder;

class RetentionActionReminderController extends Controller
{
    public function index(Request $request)
    {
        $reminders = RetentionActionReminder::query()
            ->where('user_id', $request->user()->id)
            ->with('action')
            ->latest('scheduled_for')
            ->paginate(20);

        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->orderBy('due_on')
            ->get(['id', 'action_title', 'due_on']);

        return view('focus-zone-retention-action-reminders.index', compact('reminders', 'actions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_id' => ['required', 'integer'],
            'scheduled_for' => ['required', 'date', 'after:now'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $actionExists = DB::table('focus_zone_retention_review_actions')
            ->where('id', $data['action_id'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')->exists();

        abort_unless($actionExists, 404);

        RetentionActionReminder::create([
            ...$data,
            'user_id' => $request->user()->id,
            'reminder_channel' => 'in_app',
            'status' => 'scheduled',
        ]);

        return back()->with('success', 'Reminder scheduled. This register does not send email or push notifications.');
    }

    public function cancel(Request $request, RetentionActionReminder $reminder)
    {
        abort_unless($reminder->user_id === $request->user()->id, 404);
        if ($reminder->status === 'scheduled') {
            $reminder->update(['status' => 'cancelled']);
        }

        return back()->with('success', 'Reminder updated.');
    }
}

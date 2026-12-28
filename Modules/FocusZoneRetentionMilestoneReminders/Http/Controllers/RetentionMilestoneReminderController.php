<?php

namespace Modules\FocusZoneRetentionMilestoneReminders\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionMilestoneReminders\Models\RetentionMilestoneReminder;

class RetentionMilestoneReminderController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $milestones = DB::table('focus_zone_retention_action_milestones')
            ->where('user_id', $userId)->orderBy('milestone_title')->get();
        $reminders = RetentionMilestoneReminder::where('user_id', $userId)->latest('remind_at')->paginate(20);
        return view('focus-zone-retention-milestone-reminders::index', compact('milestones', 'reminders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer'],
            'remind_at' => ['required', 'date'],
            'channel' => ['required', 'in:in_app,email'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);
        $userId = (int) $request->user()->id;
        abort_unless(DB::table('focus_zone_retention_action_milestones')
            ->where('id', $data['milestone_id'])->where('user_id', $userId)->exists(), 404);
        RetentionMilestoneReminder::create($data + ['user_id' => $userId, 'status' => 'planned']);
        return back()->with('success', 'Reminder plan saved. Delivery is not enabled by this package.');
    }

    public function update(Request $request, RetentionMilestoneReminder $reminder)
    {
        abort_unless((int) $reminder->user_id === (int) $request->user()->id, 404);
        $data = $request->validate(['status' => ['required', 'in:planned,completed,cancelled']]);
        $reminder->update($data);
        return back()->with('success', 'Reminder status updated.');
    }
}

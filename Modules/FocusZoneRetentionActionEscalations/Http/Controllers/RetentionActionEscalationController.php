<?php

namespace Modules\FocusZoneRetentionActionEscalations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionActionEscalations\Models\RetentionActionEscalation;

class RetentionActionEscalationController extends Controller
{
    public function index(Request $request)
    {
        $escalations = RetentionActionEscalation::query()
            ->where('user_id', $request->user()->id)
            ->latest()->paginate(20);

        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['pending', 'completed'])
            ->orderByDesc('id')->get(['id', 'action_title']);

        return view('focus-zone-retention-action-escalations.index', compact('escalations', 'actions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:180'],
            'details' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'in:low,normal,high,critical'],
        ]);

        $owned = DB::table('focus_zone_retention_review_actions')
            ->where('id', $data['action_id'])
            ->where('user_id', $request->user()->id)->exists();
        abort_unless($owned, 404);

        RetentionActionEscalation::create([
            ...$data,
            'user_id' => $request->user()->id,
            'status' => 'open',
        ]);

        return back()->with('success', 'Escalation recorded.');
    }

    public function update(Request $request, RetentionActionEscalation $escalation)
    {
        abort_unless($escalation->user_id === $request->user()->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:open,in_review,resolved,withdrawn'],
            'priority' => ['required', 'in:low,normal,high,critical'],
            'details' => ['nullable', 'string', 'max:5000'],
        ]);

        $data['resolved_at'] = $data['status'] === 'resolved' ? now() : null;
        $escalation->update($data);

        return back()->with('success', 'Escalation updated.');
    }
}

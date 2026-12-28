<?php

namespace Modules\FocusZoneRetentionActionChecklists\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionActionChecklists\Models\RetentionActionChecklistItem;

class RetentionActionChecklistController extends Controller
{
    public function index(Request $request)
    {
        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $request->user()->id)->orderByDesc('id')->get(['id', 'action_title']);

        $items = RetentionActionChecklistItem::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('action_id')->orderBy('sort_order')->latest('id')->paginate(30);

        return view('focus-zone-retention-action-checklists.index', compact('actions', 'items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_id' => ['required', 'integer'],
            'item_title' => ['required', 'string', 'max:180'],
        ]);

        $owned = DB::table('focus_zone_retention_review_actions')
            ->where('id', $data['action_id'])->where('user_id', $request->user()->id)->exists();
        abort_unless($owned, 404);

        $max = RetentionActionChecklistItem::where('user_id', $request->user()->id)
            ->where('action_id', $data['action_id'])->max('sort_order') ?? 0;

        RetentionActionChecklistItem::create([
            ...$data,
            'user_id' => $request->user()->id,
            'sort_order' => $max + 1,
        ]);

        return back()->with('success', 'Checklist item added.');
    }

    public function toggle(Request $request, RetentionActionChecklistItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 404);
        $completed = !$item->is_completed;
        $item->update([
            'is_completed' => $completed,
            'completed_at' => $completed ? now() : null,
        ]);

        return back()->with('success', 'Checklist item updated.');
    }

    public function destroy(Request $request, RetentionActionChecklistItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 404);
        $item->delete();

        return back()->with('success', 'Checklist item removed.');
    }
}

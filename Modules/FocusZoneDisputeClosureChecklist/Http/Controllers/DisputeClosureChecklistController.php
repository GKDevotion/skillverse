<?php

namespace Modules\FocusZoneDisputeClosureChecklist\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneDisputeClosureChecklist\Models\DisputeClosureChecklistItem;

class DisputeClosureChecklistController extends Controller
{
    private const ITEMS = [
        'supplier_contacted' => 'Supplier has been contacted',
        'evidence_reviewed' => 'Supporting evidence has been reviewed',
        'amount_verified' => 'Statement amount and references have been checked',
        'resolution_recorded' => 'Resolution outcome has been recorded',
        'follow_up_completed' => 'Required follow-up has been completed',
    ];

    public function show(StatementDispute $case)
    {
        abort_unless((int) $case->user_id === (int) auth()->id(), 404);

        $items = collect(self::ITEMS)->map(function ($label, $key) use ($case) {
            return DisputeClosureChecklistItem::firstOrCreate(
                ['user_id' => auth()->id(), 'dispute_id' => $case->id, 'item_key' => $key],
                ['item_label' => $label]
            );
        });

        $completed = $items->where('is_completed', true)->count();

        return view('focus-zone-dispute-closure-checklist.show', [
            'case' => $case, 'items' => $items, 'completed' => $completed,
            'total' => count(self::ITEMS),
        ]);
    }

    public function update(Request $request, StatementDispute $case, DisputeClosureChecklistItem $item)
    {
        abort_unless((int) $case->user_id === (int) auth()->id(), 404);
        abort_unless((int) $item->user_id === (int) auth()->id() && (int) $item->dispute_id === (int) $case->id, 404);

        $data = $request->validate([
            'is_completed' => ['required', 'boolean'],
            'note' => ['nullable', 'string', 'max:1500'],
        ]);

        $item->update([
            'is_completed' => (bool) $data['is_completed'],
            'completed_at' => $data['is_completed'] ? now() : null,
            'note' => $data['note'] ?? null,
        ]);

        return back()->with('success', 'Checklist item updated.');
    }
}

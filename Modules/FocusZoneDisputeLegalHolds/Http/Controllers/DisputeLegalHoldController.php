<?php

namespace Modules\FocusZoneDisputeLegalHolds\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;
use Modules\FocusZoneDisputeLegalHolds\Models\DisputeLegalHold;

class DisputeLegalHoldController extends Controller
{
    public function index()
    {
        $holds = DisputeLegalHold::query()
            ->where('user_id', auth()->id())
            ->latest('started_on')
            ->paginate(25);

        return view('focus-zone-dispute-legal-holds.index', compact('holds'));
    }

    public function store(Request $request, StatementDisputeArchive $archive)
    {
        abort_unless((int) $archive->user_id === (int) auth()->id(), 404);
        abort_unless($archive->restored_at === null, 422, 'Restore the archive entry before changing its hold status.');

        $data = $request->validate([
            'hold_reference' => ['nullable', 'string', 'max:80'],
            'hold_reason' => ['required', Rule::in(['litigation', 'regulatory', 'audit', 'investigation', 'other'])],
            'details' => ['nullable', 'string', 'max:4000'],
            'started_on' => ['required', 'date'],
        ]);

        DisputeLegalHold::create([
            'user_id' => auth()->id(),
            'archive_id' => $archive->id,
            ...$data,
            'status' => 'active',
        ]);

        return back()->with('success', 'Legal hold recorded. This is a tracking record, not a legal determination.');
    }

    public function release(Request $request, DisputeLegalHold $hold)
    {
        abort_unless((int) $hold->user_id === (int) auth()->id(), 404);
        abort_unless($hold->status === 'active', 422, 'This hold is not active.');

        $data = $request->validate(['released_on' => ['required', 'date', 'after_or_equal:' . $hold->started_on->format('Y-m-d')]]);

        $hold->update(['status' => 'released', 'released_on' => $data['released_on']]);

        return back()->with('success', 'Legal hold marked as released.');
    }
}

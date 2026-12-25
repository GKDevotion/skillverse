<?php

namespace Modules\FocusZoneDisputeArchive\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;

class StatementDisputeArchiveController extends Controller
{
    public function index()
    {
        $archives = StatementDisputeArchive::query()
            ->where('user_id', auth()->id())
            ->whereNull('restored_at')
            ->latest('archived_at')
            ->paginate(20);

        return view('focus-zone-dispute-archive.index', compact('archives'));
    }

    public function store(Request $request, StatementDispute $case)
    {
        abort_unless((int) $case->user_id === (int) auth()->id(), 404);
        abort_unless(in_array($case->status, ['resolved', 'closed'], true), 422, 'Only resolved or closed disputes can be archived.');

        $data = $request->validate([
            'archive_reason' => ['required', Rule::in(['completed', 'duplicate', 'reference_only', 'other'])],
            'archive_note' => ['nullable', 'string', 'max:2000'],
        ]);

        StatementDisputeArchive::updateOrCreate(
            ['user_id' => auth()->id(), 'dispute_id' => $case->id],
            [...$data, 'archived_at' => now(), 'restored_at' => null]
        );

        return back()->with('success', 'Dispute archived. The original case record remains unchanged.');
    }

    public function restore(StatementDisputeArchive $archive)
    {
        abort_unless((int) $archive->user_id === (int) auth()->id(), 404);
        abort_if($archive->restored_at !== null, 422, 'This archive entry is already restored.');

        $archive->update(['restored_at' => now()]);

        return back()->with('success', 'Dispute removed from the archive.');
    }
}

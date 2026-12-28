<?php

namespace Modules\FocusZoneRetentionMilestoneClosureArchive\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\FocusZoneRetentionMilestoneClosureArchive\Models\ClosureArchive;

class ClosureArchiveController extends Controller
{
    public function index()
    {
        $records = ClosureArchive::where('user_id', Auth::id())->latest()->paginate(15);
        return view('focus-zone-retention-milestone-closure-archive.index', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'archive_reference' => ['required', 'string', 'max:100', 'unique:focus_zone_retention_milestone_closure_archive,archive_reference'],
            'archive_title' => ['required', 'string', 'max:180'],
            'archive_location' => ['nullable', 'string', 'max:500'],
            'record_category' => ['required', 'in:closure_summary,evidence,approval,correspondence,other'],
            'archived_on' => ['nullable', 'date'],
            'review_due_on' => ['nullable', 'date', 'after_or_equal:archived_on'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['user_id'] = Auth::id();
        ClosureArchive::create($data);
        return back()->with('success', 'Archive register entry created.');
    }

    public function update(Request $request, ClosureArchive $closureArchive)
    {
        abort_unless($closureArchive->user_id === Auth::id(), 403);
        $data = $request->validate([
            'retention_status' => ['required', 'in:active,review_due,eligible_for_disposal,on_hold,disposed'],
            'review_due_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $closureArchive->update($data);
        return back()->with('success', 'Archive register entry updated.');
    }
}

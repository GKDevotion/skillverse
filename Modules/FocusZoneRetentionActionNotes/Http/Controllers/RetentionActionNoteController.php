<?php

namespace Modules\FocusZoneRetentionActionNotes\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionActionNotes\Models\RetentionActionNote;

class RetentionActionNoteController extends Controller
{
    public function index(Request $request)
    {
        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $request->user()->id)->orderByDesc('id')->get(['id', 'action_title']);

        $notes = RetentionActionNote::query()
            ->where('user_id', $request->user()->id)
            ->latest()->paginate(25);

        $titles = $actions->keyBy('id');
        return view('focus-zone-retention-action-notes.index', compact('actions', 'notes', 'titles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_id' => ['required', 'integer'],
            'note' => ['required', 'string', 'max:5000'],
            'note_type' => ['required', 'in:update,decision,blocker,completion'],
        ]);

        $exists = DB::table('focus_zone_retention_review_actions')
            ->where('id', $data['action_id'])
            ->where('user_id', $request->user()->id)->exists();
        abort_unless($exists, 404);

        RetentionActionNote::create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Action note recorded.');
    }

    public function destroy(Request $request, RetentionActionNote $note)
    {
        abort_unless($note->user_id === $request->user()->id, 404);
        $note->delete();

        return back()->with('success', 'Note removed.');
    }
}

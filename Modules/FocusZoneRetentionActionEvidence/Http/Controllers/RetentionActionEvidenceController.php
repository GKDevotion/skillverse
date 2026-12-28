<?php

namespace Modules\FocusZoneRetentionActionEvidence\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\FocusZoneRetentionActionEvidence\Models\RetentionActionEvidence;
use Modules\FocusZoneRetentionReviewActions\Models\RetentionReviewAction;

class RetentionActionEvidenceController extends Controller
{
    public function store(Request $request, RetentionReviewAction $action)
    {
        abort_unless($action->user_id === $request->user()->id, 404);

        $request->validate([
            'evidence' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $file = $request->file('evidence');
        $path = $file->store('private/retention-action-evidence/'.$request->user()->id, 'local');

        RetentionActionEvidence::create([
            'user_id' => $request->user()->id,
            'action_id' => $action->id,
            'original_name' => basename($file->getClientOriginalName()),
            'stored_path' => $path,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'file_size' => $file->getSize(),
            'disk' => 'local',
        ]);

        return back()->with('success', 'Evidence uploaded to private storage.');
    }

    public function download(Request $request, RetentionActionEvidence $evidence)
    {
        abort_unless($evidence->user_id === $request->user()->id, 404);
        abort_unless(Storage::disk($evidence->disk)->exists($evidence->stored_path), 404);

        return Storage::disk($evidence->disk)->download($evidence->stored_path, $evidence->original_name);
    }

    public function destroy(Request $request, RetentionActionEvidence $evidence)
    {
        abort_unless($evidence->user_id === $request->user()->id, 404);
        Storage::disk($evidence->disk)->delete($evidence->stored_path);
        $evidence->delete();

        return back()->with('success', 'Evidence removed.');
    }
}

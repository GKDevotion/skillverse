<?php

namespace Modules\FocusZoneDisputeArchiveActivity\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\FocusZoneDisputeArchiveActivity\Models\DisputeArchiveActivity;

class DisputeArchiveActivityController extends Controller
{
    public function index()
    {
        $activities = DisputeArchiveActivity::query()
            ->where('user_id', auth()->id())
            ->latest('occurred_at')
            ->paginate(30);

        return view('focus-zone-dispute-archive-activity.index', compact('activities'));
    }
}

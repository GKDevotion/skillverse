<?php

namespace Modules\FocusZoneDisputeArchiveRetention\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;

class DisputeArchiveRetentionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'age_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
        ]);

        $ageDays = (int) ($filters['age_days'] ?? 365);
        $query = StatementDisputeArchive::query()
            ->where('user_id', auth()->id())
            ->whereNull('restored_at');

        $total = (clone $query)->count();
        $olderThan = (clone $query)->where('archived_at', '<=', now()->subDays($ageDays))->count();
        $recent = (clone $query)->where('archived_at', '>', now()->subDays($ageDays))->count();

        $reviewCandidates = (clone $query)
            ->where('archived_at', '<=', now()->subDays($ageDays))
            ->orderBy('archived_at')
            ->paginate(20)
            ->withQueryString();

        return view('focus-zone-dispute-archive-retention.index', compact(
            'ageDays', 'total', 'olderThan', 'recent', 'reviewCandidates'
        ));
    }
}

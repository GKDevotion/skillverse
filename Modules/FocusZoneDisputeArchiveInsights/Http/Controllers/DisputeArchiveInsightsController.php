<?php

namespace Modules\FocusZoneDisputeArchiveInsights\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;

class DisputeArchiveInsightsController extends Controller
{
    public function index()
    {
        $base = StatementDisputeArchive::query()->where('user_id', auth()->id());

        $total = (clone $base)->count();
        $active = (clone $base)->whereNull('restored_at')->count();
        $restored = (clone $base)->whereNotNull('restored_at')->count();

        $reasons = (clone $base)
            ->select('archive_reason', DB::raw('COUNT(*) as total'))
            ->groupBy('archive_reason')
            ->pluck('total', 'archive_reason');

        $monthly = (clone $base)
            ->where('archived_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(archived_at, '%Y-%m') as month_key, COUNT(*) as total")
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->get();

        return view('focus-zone-dispute-archive-insights.index', compact(
            'total', 'active', 'restored', 'reasons', 'monthly'
        ));
    }
}

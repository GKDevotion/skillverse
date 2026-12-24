<?php
namespace Modules\ContentInsights\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ContentViews\Models\ContentViewEvent;

class ContentInsightsController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from') ?? now()->subDays(29)->startOfDay();
        $to = $request->date('to') ?? now()->endOfDay();
        if ($from->gt($to)) [$from, $to] = [$to->startOfDay(), $from->endOfDay()];
        $base = ContentViewEvent::query()->whereBetween('viewed_at', [$from, $to]);
        $total = (clone $base)->count();
        $uniqueUsers = (clone $base)->whereNotNull('user_id')->distinct('user_id')->count('user_id');
        $byType = (clone $base)->select('content_type', DB::raw('COUNT(*) as views'))
            ->groupBy('content_type')->orderByDesc('views')->get();
        $popular = (clone $base)->select('content_type', 'content_id', DB::raw('COUNT(*) as views'))
            ->groupBy('content_type', 'content_id')->orderByDesc('views')->limit(20)->get();
        return view('contentinsights::index', compact('from', 'to', 'total', 'uniqueUsers', 'byType', 'popular'));
    }
}

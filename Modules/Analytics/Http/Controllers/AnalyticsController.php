<?php
namespace Modules\Analytics\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Analytics\Services\AnalyticsService;
class AnalyticsController extends Controller
{
    public function index(Request $request, AnalyticsService $analytics)
    {
        $days = (int) $request->query('days', 30);
        abort_unless(in_array($days, [7, 30, 90], true), 422);
        $report = $analytics->dashboard($days);
        return view('analytics::index', compact('report', 'days'));
    }

    public function track(Request $request, AnalyticsService $analytics)
    {
        $data = $request->validate([
            'event_name' => ['required', 'regex:/^[a-zA-Z0-9_.-]{1,80}$/'],
            'page_path' => ['nullable', 'string', 'max:500'],
        ]);
        $analytics->record($data['event_name'], $request->user()?->id, $data['page_path'] ?? null);
        return response()->noContent();
    }
}

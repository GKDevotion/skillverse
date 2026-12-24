<?php
namespace Modules\Analytics\Services;
use Illuminate\Support\Facades\DB;
class AnalyticsService
{
    public function record(string $eventName, ?int $userId = null, ?string $pagePath = null): void
    {
        if (!preg_match('/^[a-z0-9_.-]{1,80}$/i', $eventName)) return;
        DB::table('analytics_page_events')->insert([
            'user_id' => $userId,
            'event_name' => $eventName,
            'page_path' => $pagePath ? substr($pagePath, 0, 500) : null,
            'event_date' => now()->toDateString(),
            'session_hash' => request()->hasSession() ? hash('sha256', (string) request()->session()->getId()) : null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function dashboard(int $days = 30): array
    {
        $from = now()->subDays(max(1, min($days, 365)) - 1)->toDateString();
        return [
            'from' => $from,
            'to' => now()->toDateString(),
            'daily' => DB::table('analytics_page_events')
                ->selectRaw('event_date, COUNT(*) as events, COUNT(DISTINCT session_hash) as sessions')
                ->where('event_date', '>=', $from)->groupBy('event_date')->orderBy('event_date')->get(),
            'top_pages' => DB::table('analytics_page_events')
                ->selectRaw('page_path, COUNT(*) as views')->where('event_name', 'page_view')
                ->where('event_date', '>=', $from)->whereNotNull('page_path')
                ->groupBy('page_path')->orderByDesc('views')->limit(10)->get(),
            'event_count' => DB::table('analytics_page_events')->where('event_date', '>=', $from)->count(),
        ];
    }
}

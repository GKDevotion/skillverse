<?php
namespace Modules\FocusCalendar\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\StudyFocus\Models\StudyFocusSession;
class FocusCalendarController extends Controller {
    public function index(Request $request) {
        $month = $request->query('month');
        try { $start = $month ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : now()->startOfMonth(); }
        catch (\Throwable $e) { $start = now()->startOfMonth(); }
        $end = $start->copy()->endOfMonth();
        $sessions = StudyFocusSession::query()
            ->where('user_id', $request->user()->id)
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->get(['id','completed_minutes','created_at']);
        $days = [];
        foreach ($sessions as $session) {
            $key = $session->created_at->format('Y-m-d');
            $days[$key] = ($days[$key] ?? 0) + (int) $session->completed_minutes;
        }
        return view('focuscalendar::index', compact('start','end','days','sessions'));
    }
}

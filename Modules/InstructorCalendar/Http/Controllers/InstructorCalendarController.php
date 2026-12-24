<?php
namespace Modules\InstructorCalendar\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class InstructorCalendarController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $month = $request->query('month');
        try { $start = $month ? Carbon::createFromFormat('Y-m', $month)->startOfMonth() : now()->startOfMonth(); }
        catch (\Throwable $e) { $start = now()->startOfMonth(); }
        $end = $start->copy()->endOfMonth();

        // Uses the Batch 16 booking table. Expected fields: instructor_id, starts_at,
        // ends_at, status, learner_id. If your booking schema stores times on a slot,
        // adapt this query to join instructor_availability_slots.
        $bookings = DB::table('instructor_session_bookings')
            ->where('instructor_id', $userId)
            ->whereBetween('starts_at', [$start, $end])
            ->orderBy('starts_at')
            ->get();

        return view('instructor-calendar::index', compact('bookings', 'start'));
    }
}

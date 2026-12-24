<?php
namespace Modules\LearnerSessionReport\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class LearnerSessionReportController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('instructor_session_bookings')
            ->where('learner_id', $request->user()->id);
        $total = (clone $query)->count();
        $completed = (clone $query)->where('status', 'completed')->count();
        $cancelled = (clone $query)->where('status', 'cancelled')->count();
        $checkedIn = (clone $query)->whereNotNull('checked_in_at')->count();
        $sessions = (clone $query)->orderByDesc('created_at')->paginate(15);
        return view('learner-session-report::index', compact('total','completed','cancelled','checkedIn','sessions'));
    }
}

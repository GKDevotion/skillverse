<?php
namespace Modules\LearnerSessionHistory\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class LearnerSessionHistoryController extends Controller
{
    public function index(Request $request)
    {
        $sessions = DB::table('instructor_session_bookings')
            ->where('learner_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(15);
        return view('learner-session-history::index', compact('sessions'));
    }
}

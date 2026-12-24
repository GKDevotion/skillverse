<?php
namespace Modules\SessionRescheduling\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\SessionRescheduling\Models\SessionRescheduleRequest;
class SessionRescheduleController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $requests = SessionRescheduleRequest::where('requester_id',$userId)->latest()->paginate(15);
        $asInstructor = SessionRescheduleRequest::whereIn('booking_id', function($q) use ($userId) {
            $q->select('id')->from('instructor_session_bookings')->where('instructor_id',$userId);
        })->latest()->paginate(15, ['*'], 'instructor_page');
        return view('session-rescheduling::index', compact('requests','asInstructor'));
    }
    public function store(Request $request, int $booking)
    {
        $data = $request->validate([
            'proposed_starts_at'=>['required','date','after:now'],
            'proposed_ends_at'=>['nullable','date','after:proposed_starts_at'],
            'reason'=>['nullable','string','max:500'],
        ]);
        $session = DB::table('instructor_session_bookings')->where('id',$booking)
            ->where('learner_id',$request->user()->id)->first();
        abort_unless($session,404);
        abort_unless(in_array($session->status,['pending','approved'],true),422,'This session cannot be rescheduled.');
        $pending = SessionRescheduleRequest::where('booking_id',$booking)->where('status','pending')->exists();
        abort_if($pending,422,'A pending reschedule request already exists.');
        SessionRescheduleRequest::create($data + ['booking_id'=>$booking,'requester_id'=>$request->user()->id]);
        return back()->with('success','Reschedule request sent to the instructor.');
    }
    public function respond(Request $request, int $id)
    {
        $data = $request->validate(['decision'=>['required','in:accepted,declined'],'response_note'=>['nullable','string','max:1000']]);
        $item = SessionRescheduleRequest::findOrFail($id);
        $session = DB::table('instructor_session_bookings')->where('id',$item->booking_id)
            ->where('instructor_id',$request->user()->id)->first();
        abort_unless($session,404);
        abort_unless($item->status === 'pending',422,'This request has already been handled.');
        $item->update(['status'=>$data['decision'],'response_note'=>$data['response_note'] ?? null,'responded_at'=>now()]);
        // Acceptance records agreement only. Update the actual booking/slot through the
        // normal booking workflow after checking instructor availability and capacity.
        return back()->with('success','Response recorded. Update the booking schedule through your normal availability workflow.');
    }
}

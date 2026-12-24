<?php
namespace Modules\SessionFollowUp\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\SessionFollowUp\Models\SessionFollowUpResource;
class SessionFollowUpController extends Controller
{
    public function instructorIndex(Request $request)
    {
        $items = SessionFollowUpResource::where('instructor_id',$request->user()->id)->latest()->paginate(15);
        return view('session-follow-up::instructor-index', compact('items'));
    }
    public function create(Request $request, int $booking)
    {
        $session = DB::table('instructor_session_bookings')->where('id',$booking)
            ->where('instructor_id',$request->user()->id)->first();
        abort_unless($session,404);
        return view('session-follow-up::create', compact('session'));
    }
    public function store(Request $request, int $booking)
    {
        $session = DB::table('instructor_session_bookings')->where('id',$booking)
            ->where('instructor_id',$request->user()->id)->first();
        abort_unless($session,404);
        $data = $request->validate([
            'title'=>['required','string','max:160'],
            'description'=>['nullable','string','max:5000'],
            'resource_url'=>['required','url','max:2048'],
            'is_visible'=>['nullable','boolean'],
        ]);
        $host = strtolower((string) parse_url($data['resource_url'], PHP_URL_SCHEME));
        abort_unless(in_array($host,['http','https'],true),422,'Only HTTP or HTTPS links are allowed.');
        SessionFollowUpResource::create($data + [
            'booking_id'=>$booking,
            'instructor_id'=>$request->user()->id,
            'is_visible'=>$request->boolean('is_visible', true),
        ]);
        return redirect()->route('instructor.follow-up')->with('success','Follow-up resource added.');
    }
    public function learnerIndex(Request $request)
    {
        $bookingIds = DB::table('instructor_session_bookings')
            ->where('learner_id',$request->user()->id)->select('id');
        $items = SessionFollowUpResource::whereIn('booking_id',$bookingIds)
            ->where('is_visible',true)->latest()->paginate(15);
        return view('session-follow-up::learner-index', compact('items'));
    }
    public function destroy(Request $request, int $resource)
    {
        $item = SessionFollowUpResource::where('id',$resource)
            ->where('instructor_id',$request->user()->id)->firstOrFail();
        $item->delete();
        return back()->with('success','Resource removed.');
    }
}

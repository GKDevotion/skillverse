<?php
namespace Modules\SessionPreparation\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\SessionPreparation\Models\SessionPreparationItem;
class SessionPreparationController extends Controller
{
    public function instructorIndex(Request $request)
    {
        $items = SessionPreparationItem::where('instructor_id',$request->user()->id)->latest()->paginate(20);
        return view('session-preparation::instructor-index',compact('items'));
    }
    public function store(Request $request, int $booking)
    {
        $session = DB::table('instructor_session_bookings')->where('id',$booking)
            ->where('instructor_id',$request->user()->id)->first();
        abort_unless($session,404);
        $data = $request->validate(['title'=>['required','string','max:160'],'instructions'=>['nullable','string','max:3000']]);
        SessionPreparationItem::create($data + [
            'booking_id'=>$booking,'instructor_id'=>$request->user()->id,
            'learner_id'=>$session->learner_id,
        ]);
        return back()->with('success','Preparation item shared with learner.');
    }
    public function learnerIndex(Request $request)
    {
        $items = SessionPreparationItem::where('learner_id',$request->user()->id)->latest()->paginate(20);
        return view('session-preparation::learner-index',compact('items'));
    }
    public function complete(Request $request, int $item)
    {
        $record = SessionPreparationItem::where('id',$item)->where('learner_id',$request->user()->id)->firstOrFail();
        $record->update(['is_completed'=>true,'completed_at'=>now()]);
        return back()->with('success','Preparation item marked complete.');
    }
    public function destroy(Request $request, int $item)
    {
        $record = SessionPreparationItem::where('id',$item)->where('instructor_id',$request->user()->id)->firstOrFail();
        $record->delete();
        return back()->with('success','Preparation item removed.');
    }
}

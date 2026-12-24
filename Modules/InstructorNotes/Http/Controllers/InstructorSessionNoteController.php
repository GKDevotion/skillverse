<?php
namespace Modules\InstructorNotes\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\InstructorNotes\Models\InstructorSessionNote;
class InstructorSessionNoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = InstructorSessionNote::where('instructor_id', $request->user()->id)->latest('updated_at')->paginate(15);
        return view('instructor-notes::index', compact('notes'));
    }
    public function edit(Request $request, int $booking)
    {
        $session = DB::table('instructor_session_bookings')
            ->where('id', $booking)->where('instructor_id', $request->user()->id)->first();
        abort_unless($session, 404);
        $note = InstructorSessionNote::where('booking_id', $booking)->where('instructor_id', $request->user()->id)->first();
        return view('instructor-notes::edit', compact('session','note'));
    }
    public function save(Request $request, int $booking)
    {
        $data = $request->validate(['notes' => ['required','string','max:20000'], 'learner_visible' => ['nullable','boolean']]);
        $session = DB::table('instructor_session_bookings')
            ->where('id', $booking)->where('instructor_id', $request->user()->id)->first();
        abort_unless($session, 404);
        InstructorSessionNote::updateOrCreate(
            ['booking_id' => $booking, 'instructor_id' => $request->user()->id],
            ['notes' => $data['notes'], 'learner_visible' => $request->boolean('learner_visible')]
        );
        return redirect()->route('instructor.notes')->with('success','Session notes saved.');
    }
}

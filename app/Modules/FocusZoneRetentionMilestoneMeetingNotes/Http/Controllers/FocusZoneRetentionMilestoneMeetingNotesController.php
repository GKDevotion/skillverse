<?php
namespace App\Modules\FocusZoneRetentionMilestoneMeetingNotes\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
class FocusZoneRetentionMilestoneMeetingNotesController extends Controller
{
    private string $table = 'focus_zone_retention_milestone_meeting_notes';
    public function index(Request $request)
    {
        abort_unless(Schema::hasTable($this->table), 503, 'Run the module migration first.');
        $rows = DB::table($this->table)->where('user_id', $request->user()->id)
            ->orderByDesc('id')->paginate(15);
        return view()->file(base_path('Modules/FocusZoneRetentionMilestoneMeetingNotes/Resources/views/index.blade.php'), compact('rows'));
    }
    public function store(Request $request)
    {
        abort_unless(Schema::hasTable($this->table), 503, 'Run the module migration first.');
        $request->validate([
            'milestone_id'=>'required|integer|min:1',
            'meeting_title'=>'required|string|max:180',
            'attendees'=>'nullable|string|max:2000',
            'discussion'=>'required|string|max:10000',
            'decisions'=>'nullable|string|max:5000',
            'recorded_on'=>'required|date',
        ]);
        DB::table($this->table)->insert(array_merge($request->only(['milestone_id', 'meeting_title', 'attendees', 'discussion', 'decisions', 'recorded_on']), [
            'user_id'=>$request->user()->id, 'created_at'=>now(), 'updated_at'=>now()
        ]));
        return redirect()->route('my-focus-zone-retention-milestone-meeting-notes.index')->with('success', 'Record saved.');
    }
    public function destroy(Request $request, int $id)
    {
        DB::table($this->table)->where('id',$id)->where('user_id',$request->user()->id)->delete();
        return redirect()->route('my-focus-zone-retention-milestone-meeting-notes.index')->with('success','Record deleted.');
    }
}

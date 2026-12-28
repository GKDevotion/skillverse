<?php
namespace App\Modules\FocusZoneRetentionMilestoneAssignments\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
class FocusZoneRetentionMilestoneAssignmentsController extends Controller
{
    private string $table = 'focus_zone_retention_milestone_assignments';
    public function index(Request $request)
    {
        abort_unless(Schema::hasTable($this->table), 503, 'Run the module migration first.');
        $rows = DB::table($this->table)->where('user_id', $request->user()->id)
            ->orderByDesc('id')->paginate(15);
        return view()->file(base_path('Modules/FocusZoneRetentionMilestoneAssignments/Resources/views/index.blade.php'), compact('rows'));
    }
    public function store(Request $request)
    {
        abort_unless(Schema::hasTable($this->table), 503, 'Run the module migration first.');
        $request->validate([
            'milestone_id'=>'required|integer|min:1',
            'assignee_name'=>'required|string|max:150',
            'assignee_role'=>'nullable|string|max:120',
            'responsibility'=>'required|string|max:2000',
            'due_on'=>'nullable|date',
            'status'=>'required|in:assigned,in_progress,completed,on_hold',
        ]);
        DB::table($this->table)->insert(array_merge($request->only(['milestone_id', 'assignee_name', 'assignee_role', 'responsibility', 'due_on', 'status']), [
            'user_id'=>$request->user()->id, 'created_at'=>now(), 'updated_at'=>now()
        ]));
        return redirect()->route('my-focus-zone-retention-milestone-assignments.index')->with('success', 'Record saved.');
    }
    public function destroy(Request $request, int $id)
    {
        DB::table($this->table)->where('id',$id)->where('user_id',$request->user()->id)->delete();
        return redirect()->route('my-focus-zone-retention-milestone-assignments.index')->with('success','Record deleted.');
    }
}

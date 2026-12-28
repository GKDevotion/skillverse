<?php
namespace App\Modules\FocusZoneRetentionMilestoneClosureChecklist\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class RetentionMilestoneClosureChecklistController extends Controller {
 private string $table='focus_zone_retention_milestone_closure_checklists';
 public function index(Request $request) {
  abort_unless(Schema::hasTable($this->table),503,'Run the module migration first.');
  $rows=DB::table($this->table)->where('user_id',$request->user()->id)->orderByDesc('id')->paginate(15);
  return view('focuszoneretentionmilestoneclosurechecklist::index',compact('rows'));
 }
 public function store(Request $request) {
  $data=$request->validate([
   'milestone_id'=>'required|integer|min:1','item_title'=>'required|string|max:180',
   'is_complete'=>'required|boolean','evidence_note'=>'nullable|string|max:2000'
  ]);
  DB::table($this->table)->insert([
   'user_id'=>$request->user()->id,'milestone_id'=>$data['milestone_id'],
   'item_title'=>$data['item_title'],'is_complete'=>$data['is_complete'],
   'evidence_note'=>$data['evidence_note']??null,
   'completed_at'=>$data['is_complete']?now():null,'created_at'=>now(),'updated_at'=>now()
  ]);
  return redirect()->route('my-focus-zone-retention-milestone-closure-checklists.index')->with('success','Record saved.');
 }
 public function destroy(Request $request,int $id) {
  DB::table($this->table)->where('id',$id)->where('user_id',$request->user()->id)->delete();
  return redirect()->route('my-focus-zone-retention-milestone-closure-checklists.index')->with('success','Record deleted.');
 }
}

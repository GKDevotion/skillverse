<?php
namespace App\Modules\FocusZoneRetentionMilestoneClosureBlockers\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class ClosureBlockerController extends Controller {
 private string $table='focus_zone_retention_milestone_closure_blockers';
 public function index(Request $request) {
  abort_unless(Schema::hasTable($this->table),503,'Run the module migration first.');
  $rows=DB::table($this->table)->where('user_id',$request->user()->id)->orderByDesc('id')->paginate(15);
  return view('focuszoneretentionmilestoneclosureblockers::index',compact('rows'));
 }
 public function store(Request $request) {
  $data=$request->validate(['milestone_id'=>'required|integer|min:1','blocker_title'=>'required|string|max:180','description'=>'nullable|string|max:4000','severity'=>'required|in:low,medium,high,critical','status'=>'required|in:open,in_progress,resolved,accepted','owner_name'=>'nullable|string|max:150','target_resolution_on'=>'nullable|date']);
  DB::table($this->table)->insert($data+['user_id'=>$request->user()->id,'created_at'=>now(),'updated_at'=>now()]);
  return redirect()->route('my-focus-zone-retention-milestone-closure-blockers.index')->with('success','Record saved.');
 }
 public function destroy(Request $request,int $id) {
  DB::table($this->table)->where('id',$id)->where('user_id',$request->user()->id)->delete();
  return redirect()->route('my-focus-zone-retention-milestone-closure-blockers.index')->with('success','Record deleted.');
 }
}

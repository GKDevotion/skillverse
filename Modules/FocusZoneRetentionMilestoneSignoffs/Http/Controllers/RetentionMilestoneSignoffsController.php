<?php
namespace App\Modules\FocusZoneRetentionMilestoneSignoffs\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class RetentionMilestoneSignoffsController extends Controller {
 private string $table='focus_zone_retention_milestone_signoffs';
 public function index(Request $request) {
  abort_unless(Schema::hasTable($this->table),503,'Run the module migration first.');
  $rows=DB::table($this->table)->where('user_id',$request->user()->id)->orderByDesc('id')->paginate(15);
  return view('focuszoneretentionmilestonesignoffs::index',compact('rows'));
 }
 public function store(Request $request) {
  $data=$request->validate([
   'milestone_id'=>'required|integer|min:1','reviewer_name'=>'required|string|max:150',
   'reviewer_role'=>'nullable|string|max:120','requested_on'=>'required|date',
   'status'=>'required|in:requested,approved,changes_requested,declined',
   'response_note'=>'nullable|string|max:3000','responded_on'=>'nullable|date'
  ]);
  DB::table($this->table)->insert($data+['user_id'=>$request->user()->id,'created_at'=>now(),'updated_at'=>now()]);
  return redirect()->route('my-focus-zone-retention-milestone-signoffs.index')->with('success','Record saved.');
 }
 public function destroy(Request $request,int $id) {
  DB::table($this->table)->where('id',$id)->where('user_id',$request->user()->id)->delete();
  return redirect()->route('my-focus-zone-retention-milestone-signoffs.index')->with('success','Record deleted.');
 }
}

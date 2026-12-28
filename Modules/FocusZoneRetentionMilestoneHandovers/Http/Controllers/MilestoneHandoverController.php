<?php
namespace App\Modules\FocusZoneRetentionMilestoneHandovers\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class MilestoneHandoverController extends Controller {
 private string $table='focus_zone_retention_milestone_handovers';
 public function index(Request $request) {
  abort_unless(Schema::hasTable($this->table),503,'Run the module migration first.');
  $rows=DB::table($this->table)->where('user_id',$request->user()->id)->orderByDesc('id')->paginate(15);
  return view('focuszoneretentionmilestonehandovers::index',compact('rows'));
 }
 public function store(Request $request) {
  $data=$request->validate(['milestone_id'=>'required|integer|min:1','handover_to'=>'required|string|max:150','handover_role'=>'nullable|string|max:120','handover_on'=>'required|date','scope_summary'=>'required|string|max:4000','handover_status'=>'required|in:planned,handed_over,acknowledged,returned','acknowledgement_note'=>'nullable|string|max:2500']);
  DB::table($this->table)->insert($data+['user_id'=>$request->user()->id,'created_at'=>now(),'updated_at'=>now()]);
  return redirect()->route('my-focus-zone-retention-milestone-handovers.index')->with('success','Record saved.');
 }
 public function destroy(Request $request,int $id) {
  DB::table($this->table)->where('id',$id)->where('user_id',$request->user()->id)->delete();
  return redirect()->route('my-focus-zone-retention-milestone-handovers.index')->with('success','Record deleted.');
 }
}

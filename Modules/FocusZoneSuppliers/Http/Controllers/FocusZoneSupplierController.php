<?php
namespace Modules\FocusZoneSuppliers\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneSuppliers\Models\FocusZoneSupplier as Supplier;
class FocusZoneSupplierController extends Controller {
 public function index(Request $r){$suppliers=Supplier::where('user_id',$r->user()->id)->orderBy('supplier_name')->paginate(20);return view('focuszonesuppliers::index',compact('suppliers'));}
 public function store(Request $r){
  $d=$r->validate(['supplier_name'=>'required|string|max:150','contact_name'=>'nullable|string|max:120','email'=>'nullable|email|max:191','phone'=>'nullable|string|max:40','website'=>'nullable|url|max:255','notes'=>'nullable|string|max:3000']);
  Supplier::create($d+['user_id'=>$r->user()->id,'is_active'=>true]);return back()->with('success','Supplier saved.');
 }
 public function update(Request $r,Supplier $supplier){
  abort_unless($supplier->user_id===$r->user()->id,403);
  $d=$r->validate(['supplier_name'=>'required|string|max:150','contact_name'=>'nullable|string|max:120','email'=>'nullable|email|max:191','phone'=>'nullable|string|max:40','website'=>'nullable|url|max:255','notes'=>'nullable|string|max:3000']);
  $supplier->update($d);return back()->with('success','Supplier updated.');
 }
 public function toggle(Request $r,Supplier $supplier){abort_unless($supplier->user_id===$r->user()->id,403);$supplier->update(['is_active'=>!$supplier->is_active]);return back();}
 public function destroy(Request $r,Supplier $supplier){abort_unless($supplier->user_id===$r->user()->id,403);$supplier->delete();return back()->with('success','Supplier deleted. Existing inventory records are unchanged.');}
}

<?php
namespace Modules\FocusZoneQuoteDecisions\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZoneSupplierQuotes\Models\FocusZoneSupplierQuote as Quote;
class FocusZoneQuoteDecisionController extends Controller {
 public function index(Request $r) {
  $quotes=Quote::where('user_id',$r->user()->id)->where('status','pending')->orderBy('inventory_item_id')->orderBy('unit_price')->paginate(30);
  return view('focuszonequotedecisions::index',compact('quotes'));
 }
 public function decide(Request $r,Quote $quote) {
  abort_unless($quote->user_id===$r->user()->id,403);
  $d=$r->validate(['decision'=>'required|in:selected,rejected']);
  DB::transaction(function()use($r,$quote,$d){
   $current=Quote::whereKey($quote->id)->where('user_id',$r->user()->id)->lockForUpdate()->firstOrFail();
   if($current->status!=='pending') throw ValidationException::withMessages(['decision'=>'This quote has already been decided.']);
   if($d['decision']==='selected'){
    Quote::where('user_id',$r->user()->id)->where('inventory_item_id',$current->inventory_item_id)->where('status','selected')->lockForUpdate()->update(['status'=>'rejected','decision_at'=>now()]);
   }
   $current->status=$d['decision'];$current->decision_at=now();$current->save();
  },3);
  return back()->with('success','Quote decision saved. Selecting a quote only records your preference; it does not create an order.');
 }
}

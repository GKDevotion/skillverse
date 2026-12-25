<?php
namespace Modules\FocusZoneStatementDisputeSlaReports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
class StatementDisputeSlaReportController extends Controller {
 public function index(){
  $now=now();
  $base=StatementDispute::where('user_id',auth()->id())->whereNotIn('status',['resolved','closed']);
  $responseOverdue=(clone $base)->whereNotNull('response_due_at')->where('response_due_at','<',$now)->count();
  $resolutionOverdue=(clone $base)->whereNotNull('resolution_due_at')->where('resolution_due_at','<',$now)->count();
  $upcoming=(clone $base)->where(function($q)use($now){$q->whereBetween('response_due_at',[$now,$now->copy()->addDays(3)])->orWhereBetween('resolution_due_at',[$now,$now->copy()->addDays(3)]);})->count();
  $cases=(clone $base)->where(function($q)use($now){$q->where('response_due_at','<',$now)->orWhere('resolution_due_at','<',$now)->orWhereBetween('response_due_at',[$now,$now->copy()->addDays(3)])->orWhereBetween('resolution_due_at',[$now,$now->copy()->addDays(3)]);})->orderByRaw('COALESCE(resolution_due_at, response_due_at) ASC')->paginate(25);
  return view('focuszonestatementdisputeslareports::index',compact('responseOverdue','resolutionOverdue','upcoming','cases'));
 }
}

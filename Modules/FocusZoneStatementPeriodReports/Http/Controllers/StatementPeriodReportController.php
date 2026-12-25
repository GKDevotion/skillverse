<?php
namespace Modules\FocusZoneStatementPeriodReports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
class StatementPeriodReportController extends Controller {
 public function index(Request $request) {
  $filters=$request->validate(['from'=>['nullable','date'],'to'=>['nullable','date','after_or_equal:from']]);
  $query=SupplierStatementLine::where('user_id',auth()->id());
  if(!empty($filters['from'])) $query->whereDate('statement_date','>=',$filters['from']);
  if(!empty($filters['to'])) $query->whereDate('statement_date','<=',$filters['to']);
  $summary=(clone $query)->select('currency',
   DB::raw('COUNT(*) as entries'),
   DB::raw('SUM(debit_amount) as debits'),
   DB::raw('SUM(credit_amount) as credits'),
   DB::raw("SUM(CASE WHEN match_status='matched' THEN 1 ELSE 0 END) as matched_count"),
   DB::raw("SUM(CASE WHEN match_status='unmatched' THEN 1 ELSE 0 END) as unmatched_count"),
   DB::raw("SUM(CASE WHEN match_status='review' THEN 1 ELSE 0 END) as review_count")
  )->groupBy('currency')->orderBy('currency')->get();
  $daily=(clone $query)->select('statement_date','currency',DB::raw('COUNT(*) as entries'),DB::raw('SUM(debit_amount) as debits'),DB::raw('SUM(credit_amount) as credits'))->groupBy('statement_date','currency')->orderByDesc('statement_date')->limit(120)->get();
  return view('focuszonestatementperiodreports::index',compact('summary','daily','filters'));
 }
}

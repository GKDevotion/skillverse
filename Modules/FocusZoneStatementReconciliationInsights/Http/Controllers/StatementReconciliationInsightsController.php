<?php
namespace Modules\FocusZoneStatementReconciliationInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
class StatementReconciliationInsightsController extends Controller {
 public function index() {
  $base=SupplierStatementLine::where('user_id',auth()->id());
  $totals=(clone $base)->select('currency','match_status',DB::raw('COUNT(*) as line_count'),DB::raw('SUM(debit_amount) as debit_total'),DB::raw('SUM(credit_amount) as credit_total'))->groupBy('currency','match_status')->orderBy('currency')->get();
  $suppliers=(clone $base)->select('supplier_name','currency',DB::raw('COUNT(*) as line_count'),DB::raw('SUM(debit_amount) as debit_total'),DB::raw('SUM(credit_amount) as credit_total'))->groupBy('supplier_name','currency')->orderBy('supplier_name')->get();
  return view('focuszonestatementreconciliationinsights::index',compact('totals','suppliers'));
 }
}

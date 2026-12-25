<?php
namespace Modules\FocusZoneStatementMatchHistory\Http\Controllers;
use App\Http\Controllers\Controller;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
use Modules\FocusZoneStatementMatchHistory\Models\StatementMatchHistory;
class StatementMatchHistoryController extends Controller {
 public function index(SupplierStatementLine $line) {
  abort_unless((int)$line->user_id===(int)auth()->id(),404);
  $history=StatementMatchHistory::where('user_id',auth()->id())->where('statement_line_id',$line->id)->latest()->paginate(30);
  return view('focuszonestatementmatchhistory::index',compact('line','history'));
 }
}

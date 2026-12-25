<?php
namespace Modules\FocusZoneStatementDisputeReports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
class StatementDisputeReportController extends Controller {
 public function index(){ $base=StatementDispute::where('user_id',auth()->id());$total=(clone $base)->count();$open=(clone $base)->whereNotIn('status',['resolved','closed'])->count();$resolved=(clone $base)->where('status','resolved')->count();$byStatus=(clone $base)->select('status',DB::raw('COUNT(*) as total'))->groupBy('status')->orderBy('status')->get();$byReason=(clone $base)->select('reason',DB::raw('COUNT(*) as total'))->groupBy('reason')->orderByDesc('total')->get();return view('focuszonestatementdisputereports::index',compact('total','open','resolved','byStatus','byReason'));}
 public function export(Request $request){$filters=$request->validate(['status'=>['nullable','in:open,awaiting_supplier,under_review,on_hold,resolved,closed'],'from'=>['nullable','date'],'to'=>['nullable','date','after_or_equal:from']]);$query=StatementDispute::where('user_id',auth()->id())->when($filters['status']??null,fn($q,$v)=>$q->where('status',$v))->when($filters['from']??null,fn($q,$v)=>$q->whereDate('created_at','>=',$v))->when($filters['to']??null,fn($q,$v)=>$q->whereDate('created_at','<=',$v))->orderBy('created_at');$rows=$query->get();$name='statement-disputes-'.now()->format('Ymd-His').'.csv';return response()->streamDownload(function()use($rows){$out=fopen('php://output','w');fputcsv($out,['Case Number','Statement Line ID','Reason','Description','Priority','Status','Target Resolution','Created At']);foreach($rows as $r){fputcsv($out,[$r->case_number,$r->statement_line_id,$r->reason,$r->description,$r->priority,$r->status,$r->target_resolution_on?->format('Y-m-d'),$r->created_at?->toDateTimeString()]);}fclose($out);},$name,['Content-Type'=>'text/csv; charset=UTF-8']);}
}

<?php
namespace Modules\FocusZoneSupplierStatementExports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
class SupplierStatementExportController extends Controller {
 public function __invoke(Request $request): StreamedResponse {
  $filters=$request->validate([
   'from'=>['nullable','date'],'to'=>['nullable','date','after_or_equal:from'],
   'match_status'=>['nullable','in:unmatched,matched,review'],'currency'=>['nullable','string','size:3'],
  ]);
  $query=SupplierStatementLine::where('user_id',auth()->id())->orderBy('statement_date')->orderBy('id');
  if(!empty($filters['from'])) $query->whereDate('statement_date','>=',$filters['from']);
  if(!empty($filters['to'])) $query->whereDate('statement_date','<=',$filters['to']);
  if(!empty($filters['match_status'])) $query->where('match_status',$filters['match_status']);
  if(!empty($filters['currency'])) $query->where('currency',strtoupper($filters['currency']));
  $filename='supplier-statement-lines-'.now()->format('Ymd-His').'.csv';
  return response()->streamDownload(function() use($query) {
   $out=fopen('php://output','w');
   fputcsv($out,['Statement Date','Supplier','Reference','Entry Type','Debit','Credit','Currency','Description','Invoice ID','Match Status']);
   $query->chunk(500,function($rows) use($out) {
    foreach($rows as $line) fputcsv($out,[$line->statement_date?->format('Y-m-d'),$line->supplier_name,$line->reference_number,$line->entry_type,$line->debit_amount,$line->credit_amount,$line->currency,$line->description,$line->invoice_id,$line->match_status]);
   });
   fclose($out);
  },$filename,['Content-Type'=>'text/csv; charset=UTF-8']);
 }
}

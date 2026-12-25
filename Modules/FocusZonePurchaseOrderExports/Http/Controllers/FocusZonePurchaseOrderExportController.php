<?php
namespace Modules\FocusZonePurchaseOrderExports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
class FocusZonePurchaseOrderExportController extends Controller {
 public function index(Request $r):StreamedResponse {
  $d=$r->validate(['from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from']);
  $q=DB::table('focus_zone_purchase_orders')->where('user_id',$r->user()->id)->orderBy('ordered_on')->orderBy('id');
  if(!empty($d['from']))$q->whereDate('ordered_on','>=',$d['from']);
  if(!empty($d['to']))$q->whereDate('ordered_on','<=',$d['to']);
  $rows=$q->get(['order_number','item_name','quantity','unit','unit_price','currency','line_total','ordered_on','expected_on','status']);
  return response()->streamDownload(function()use($rows){
   $out=fopen('php://output','w');fputcsv($out,['Order Number','Item','Quantity','Unit','Unit Price','Currency','Line Total','Order Date','Expected Date','Status']);
   foreach($rows as $row) fputcsv($out,[(string)$row->order_number,(string)$row->item_name,(int)$row->quantity,(string)$row->unit,(string)$row->unit_price,(string)$row->currency,(string)$row->line_total,(string)$row->ordered_on,(string)$row->expected_on,(string)$row->status]);
   fclose($out);
  },'skillverse-purchase-orders.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
 }
}

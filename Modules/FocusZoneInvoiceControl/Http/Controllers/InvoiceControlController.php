<?php
namespace Modules\FocusZoneInvoiceControl\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneInvoicePaymentAllocations\Models\InvoicePaymentAllocation;
class InvoiceControlController extends Controller {
    public function index() {
        $invoices=SupplierInvoice::where('user_id',auth()->id())->orderBy('due_date')->get();
        $allocated=InvoicePaymentAllocation::where('user_id',auth()->id())
            ->select('invoice_id',DB::raw('SUM(allocated_amount) as allocated_total'))
            ->groupBy('invoice_id')->pluck('allocated_total','invoice_id');
        $today=now()->startOfDay();
        $rows=$invoices->map(function($invoice) use($allocated,$today) {
            $paid=(float)($allocated[$invoice->id]??0);
            $total=(float)$invoice->invoice_total;
            $balance=max(0,$total-$paid);
            $due=$invoice->due_date ? $invoice->due_date->copy()->startOfDay() : null;
            return [
                'invoice'=>$invoice,'allocated'=>$paid,'balance'=>$balance,
                'overdue_days'=>$due && $balance>0 && $due->lt($today) ? (int)$due->diffInDays($today) : 0,
                'state'=>$balance<=0.005 ? 'Allocated in full' : (!$due ? 'No due date' : ($due->lt($today) ? 'Overdue' : 'Open')),
            ];
        });
        $totals=$rows->groupBy(fn($r)=>strtoupper($r['invoice']->currency))
            ->map(fn($items)=>['invoice_total'=>$items->sum(fn($r)=> (float)$r['invoice']->invoice_total),'allocated'=>$items->sum('allocated'),'balance'=>$items->sum('balance'),'count'=>$items->count()]);
        return view('focuszoneinvoicecontrol::index',compact('rows','totals'));
    }
}

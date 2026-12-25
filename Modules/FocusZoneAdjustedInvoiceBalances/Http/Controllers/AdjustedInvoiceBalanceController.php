<?php
namespace Modules\FocusZoneAdjustedInvoiceBalances\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneInvoicePaymentAllocations\Models\InvoicePaymentAllocation;
use Modules\FocusZoneCreditNoteApplications\Models\CreditNoteApplication;
class AdjustedInvoiceBalanceController extends Controller {
    public function index() {
        $paid=InvoicePaymentAllocation::where('user_id',auth()->id())->select('invoice_id',DB::raw('SUM(allocated_amount) as total'))->groupBy('invoice_id')->pluck('total','invoice_id');
        $credits=CreditNoteApplication::where('user_id',auth()->id())->select('invoice_id',DB::raw('SUM(applied_amount) as total'))->groupBy('invoice_id')->pluck('total','invoice_id');
        $invoices=SupplierInvoice::where('user_id',auth()->id())->orderBy('due_date')->get();
        $rows=$invoices->map(function($invoice) use($paid,$credits) {
            $payment=(float)($paid[$invoice->id]??0);
            $credit=(float)($credits[$invoice->id]??0);
            $gross=(float)$invoice->invoice_total;
            $balance=max(0,$gross-$payment-$credit);
            return ['invoice'=>$invoice,'paid'=>$payment,'credit'=>$credit,'balance'=>$balance,
                'overdue'=>$balance>0.005 && $invoice->due_date && $invoice->due_date->lt(today())];
        });
        $currencyTotals=$rows->groupBy(fn($r)=>strtoupper($r['invoice']->currency))->map(fn($group)=>[
            'gross'=>$group->sum(fn($r)=> (float)$r['invoice']->invoice_total),
            'paid'=>$group->sum('paid'),'credits'=>$group->sum('credit'),'balance'=>$group->sum('balance'),
        ]);
        return view('focuszoneadjustedinvoicebalances::index',compact('rows','currencyTotals'));
    }
}

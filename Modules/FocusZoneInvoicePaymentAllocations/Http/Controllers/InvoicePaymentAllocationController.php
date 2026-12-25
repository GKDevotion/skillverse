<?php
namespace Modules\FocusZoneInvoicePaymentAllocations\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZonePurchaseOrderPayments\Models\PurchaseOrderPayment;
use Modules\FocusZoneInvoicePaymentAllocations\Models\InvoicePaymentAllocation;

class InvoicePaymentAllocationController extends Controller {
    public function index(SupplierInvoice $invoice) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        $payments=PurchaseOrderPayment::where('user_id',auth()->id())->where('currency',$invoice->currency)->orderByDesc('paid_on')->get();
        $allocations=InvoicePaymentAllocation::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->with([])->get();
        $allocatedByPayment=InvoicePaymentAllocation::where('user_id',auth()->id())->select('payment_id',DB::raw('SUM(allocated_amount) as allocated_total'))->groupBy('payment_id')->pluck('allocated_total','payment_id');
        return view('focuszoneinvoicepaymentallocations::index',compact('invoice','payments','allocations','allocatedByPayment'));
    }
    public function store(Request $request,SupplierInvoice $invoice) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        $data=$request->validate(['payment_id'=>['required','integer'],'allocated_amount'=>['required','numeric','gt:0','max:999999999999']]);
        $payment=PurchaseOrderPayment::where('user_id',auth()->id())->findOrFail($data['payment_id']);
        abort_unless(strtoupper($payment->currency)===strtoupper($invoice->currency),422,'Payment and invoice currencies must match.');
        DB::transaction(function() use($invoice,$payment,$data) {
            $already=(float)InvoicePaymentAllocation::where('user_id',auth()->id())->where('payment_id',$payment->id)->lockForUpdate()->sum('allocated_amount');
            if ($already+(float)$data['allocated_amount']>(float)$payment->amount+0.00001) {
                throw \Illuminate\Validation\ValidationException::withMessages(['allocated_amount'=>'Allocation exceeds the unallocated amount of this payment.']);
            }
            $invoiceAllocated=(float)InvoicePaymentAllocation::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->lockForUpdate()->sum('allocated_amount');
            if ($invoiceAllocated+(float)$data['allocated_amount']>(float)$invoice->invoice_total+0.00001) {
                throw \Illuminate\Validation\ValidationException::withMessages(['allocated_amount'=>'Allocation exceeds the remaining invoice balance.']);
            }
            $existing=InvoicePaymentAllocation::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->where('payment_id',$payment->id)->first();
            if ($existing) $existing->increment('allocated_amount',(float)$data['allocated_amount']);
            else InvoicePaymentAllocation::create(['user_id'=>auth()->id(),'invoice_id'=>$invoice->id,'payment_id'=>$payment->id,'allocated_amount'=>$data['allocated_amount']]);
        });
        return back()->with('success','Payment amount allocated to invoice.');
    }
    public function destroy(SupplierInvoice $invoice,InvoicePaymentAllocation $allocation) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        abort_unless((int)$allocation->user_id===(int)auth()->id() && (int)$allocation->invoice_id===(int)$invoice->id,404);
        $allocation->delete();
        return back()->with('success','Payment allocation removed.');
    }
}

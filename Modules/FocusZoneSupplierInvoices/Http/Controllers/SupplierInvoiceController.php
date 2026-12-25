<?php
namespace Modules\FocusZoneSupplierInvoices\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;

class SupplierInvoiceController extends Controller
{
    public function index()
    {
        $invoices = SupplierInvoice::where('user_id',auth()->id())->latest('invoice_date')->paginate(20);
        return view('focuszonesupplierinvoices::index',compact('invoices'));
    }

    public function create()
    {
        $orders = FocusZonePurchaseOrder::where('user_id',auth()->id())->orderByDesc('id')->get(['id','order_number']);
        return view('focuszonesupplierinvoices::create',compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_order_id'=>['nullable','integer'],
            'invoice_number'=>['required','string','max:100'],
            'supplier_name'=>['required','string','max:160'],
            'invoice_date'=>['required','date'],
            'due_date'=>['nullable','date','after_or_equal:invoice_date'],
            'invoice_total'=>['required','numeric','gt:0','max:999999999999'],
            'currency'=>['required','string','size:3'],
            'note'=>['nullable','string','max:3000'],
        ]);
        if (!empty($data['purchase_order_id'])) {
            FocusZonePurchaseOrder::where('user_id',auth()->id())->findOrFail($data['purchase_order_id']);
        }
        $data['user_id']=auth()->id();
        $data['currency']=strtoupper($data['currency']);
        SupplierInvoice::create($data);
        return redirect()->route('focus-zone-supplier-invoices.index')->with('success','Supplier invoice recorded.');
    }

    public function show(SupplierInvoice $invoice)
    {
        abort_unless((int)$invoice->user_id === (int)auth()->id(),404);
        return view('focuszonesupplierinvoices::show',compact('invoice'));
    }

    public function update(Request $request, SupplierInvoice $invoice)
    {
        abort_unless((int)$invoice->user_id === (int)auth()->id(),404);
        $data=$request->validate([
            'status'=>['required','in:received,under_review,approved,disputed,paid,void'],
            'note'=>['nullable','string','max:3000'],
        ]);
        $invoice->update($data);
        return back()->with('success','Invoice status updated.');
    }
}

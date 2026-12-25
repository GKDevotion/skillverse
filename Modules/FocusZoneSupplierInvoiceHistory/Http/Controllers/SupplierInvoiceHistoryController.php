<?php
namespace Modules\FocusZoneSupplierInvoiceHistory\Http\Controllers;
use App\Http\Controllers\Controller;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneSupplierInvoiceHistory\Models\SupplierInvoiceHistory;
class SupplierInvoiceHistoryController extends Controller {
    public function index(SupplierInvoice $invoice) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        $history=SupplierInvoiceHistory::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->latest('changed_at')->get();
        return view('focuszonesupplierinvoicehistory::index',compact('invoice','history'));
    }
}

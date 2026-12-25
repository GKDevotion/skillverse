<?php
namespace Modules\FocusZoneInvoiceVariance\Http\Controllers;
use App\Http\Controllers\Controller;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;

class InvoiceVarianceController extends Controller {
    public function index() {
        $invoices=SupplierInvoice::where('user_id',auth()->id())->whereNotNull('purchase_order_id')->latest('invoice_date')->get();
        $orders=FocusZonePurchaseOrder::where('user_id',auth()->id())->get()->keyBy('id');
        $rows=$invoices->map(function($invoice) use($orders) {
            $order=$orders->get($invoice->purchase_order_id);
            if (!$order) return null;
            $orderCurrency=strtoupper((string)($order->currency ?: 'INR'));
            $invoiceCurrency=strtoupper((string)$invoice->currency);
            $comparable=$orderCurrency===$invoiceCurrency;
            $orderValue=(float)($order->line_total ?? 0);
            $invoiceValue=(float)$invoice->invoice_total;
            return [
                'invoice'=>$invoice,'order'=>$order,'comparable'=>$comparable,
                'order_currency'=>$orderCurrency,'order_value'=>$orderValue,
                'difference'=>$comparable ? $invoiceValue-$orderValue : null,
            ];
        })->filter()->values();
        return view('focuszoneinvoicevariance::index',compact('rows'));
    }
}

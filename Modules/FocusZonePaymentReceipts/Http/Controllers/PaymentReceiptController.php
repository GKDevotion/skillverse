<?php
namespace Modules\FocusZonePaymentReceipts\Http\Controllers;
use App\Http\Controllers\Controller;
use Modules\FocusZonePurchaseOrderPayments\Models\PurchaseOrderPayment;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;

class PaymentReceiptController extends Controller
{
    public function show(PurchaseOrderPayment $payment)
    {
        abort_unless((int)$payment->user_id === (int)auth()->id(), 404);
        $order = FocusZonePurchaseOrder::where('user_id',auth()->id())->findOrFail($payment->purchase_order_id);
        return view('focuszonepaymentreceipts::show', compact('payment','order'));
    }
}

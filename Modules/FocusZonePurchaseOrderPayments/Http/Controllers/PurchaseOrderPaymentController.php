<?php

namespace Modules\FocusZonePurchaseOrderPayments\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;
use Modules\FocusZonePurchaseOrderPayments\Models\PurchaseOrderPayment;

class PurchaseOrderPaymentController extends Controller
{
    public function index(FocusZonePurchaseOrder $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 404);
        $payments = PurchaseOrderPayment::where('user_id', auth()->id())->where('purchase_order_id', $order->id)->orderByDesc('paid_on')->get();
        return view('focuszonepurchaseorderpayments::index', compact('order', 'payments'));
    }

    public function store(Request $request, FocusZonePurchaseOrder $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 404);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'currency' => ['required', 'string', 'size:3'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,cheque,other'],
            'reference_number' => ['nullable', 'string', 'max:120'],
            'paid_on' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['currency'] = strtoupper($data['currency']);
        $data['user_id'] = auth()->id();
        $data['purchase_order_id'] = $order->id;
        PurchaseOrderPayment::create($data);
        return back()->with('success', 'Offline payment record added.');
    }

    public function destroy(PurchaseOrderPayment $payment)
    {
        abort_unless((int) $payment->user_id === (int) auth()->id(), 404);
        $payment->delete();
        return back()->with('success', 'Payment record deleted.');
    }
}

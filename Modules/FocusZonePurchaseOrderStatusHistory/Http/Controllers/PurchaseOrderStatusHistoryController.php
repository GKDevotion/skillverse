<?php

namespace Modules\FocusZonePurchaseOrderStatusHistory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;
use Modules\FocusZonePurchaseOrderStatusHistory\Models\PurchaseOrderStatusHistory;

class PurchaseOrderStatusHistoryController extends Controller
{
    public function index(FocusZonePurchaseOrder $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 404);

        $history = PurchaseOrderStatusHistory::where('user_id', auth()->id())
            ->where('purchase_order_id', $order->id)
            ->latest('changed_at')
            ->get();

        return view('focuszonepurchaseorderstatushistory::index', compact('order', 'history'));
    }

    public function store(Request $request, FocusZonePurchaseOrder $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 404);

        $data = $request->validate([
            'new_status' => ['required', 'string', 'max:40'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        // This module logs a status event only; it deliberately does not mutate the purchase order.
        PurchaseOrderStatusHistory::create([
            'user_id' => auth()->id(),
            'purchase_order_id' => $order->id,
            'old_status' => (string) ($order->status ?? ''),
            'new_status' => $data['new_status'],
            'reason' => $data['reason'] ?? null,
            'changed_at' => now(),
        ]);

        return back()->with('success', 'Status history entry recorded. Update the purchase order status in its existing workflow separately.');
    }
}

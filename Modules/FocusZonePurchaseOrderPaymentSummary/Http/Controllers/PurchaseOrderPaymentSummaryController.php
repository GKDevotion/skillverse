<?php

namespace Modules\FocusZonePurchaseOrderPaymentSummary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;
use Modules\FocusZonePurchaseOrderPayments\Models\PurchaseOrderPayment;

class PurchaseOrderPaymentSummaryController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $payments = PurchaseOrderPayment::query()
            ->where('user_id', $userId)
            ->select('currency', DB::raw('SUM(amount) as paid_total'), DB::raw('COUNT(*) as payment_count'))
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $orders = FocusZonePurchaseOrder::query()
            ->where('user_id', $userId)
            ->get(['id', 'order_number', 'currency', 'line_total', 'status']);

        $orderTotals = $orders->groupBy(fn ($order) => strtoupper((string) ($order->currency ?: 'INR')))
            ->map(fn ($items) => [
                'order_count' => $items->count(),
                'order_total' => $items->sum(fn ($order) => (float) ($order->line_total ?? 0)),
            ]);

        $paidByCurrency = $payments->keyBy('currency');

        return view('focuszonepurchaseorderpaymentsummary::index', compact('payments', 'orderTotals', 'paidByCurrency'));
    }
}

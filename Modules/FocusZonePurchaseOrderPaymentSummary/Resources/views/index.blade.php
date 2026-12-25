@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-1">Purchase Order Payment Summary</h1>
    <p class="text-muted">Totals are grouped by currency; different currencies are never combined.</p>
    <div class="card"><div class="table-responsive"><table class="table table-striped mb-0">
        <thead><tr><th>Currency</th><th>Orders</th><th>Order value</th><th>Payments recorded</th><th>Paid total</th><th>Unpaid balance*</th></tr></thead>
        <tbody>
        @php($currencies = collect($orderTotals)->keys()->merge($payments->pluck('currency'))->unique()->sort())
        @forelse($currencies as $currency)
            @php($orderData = $orderTotals->get($currency, ['order_count' => 0, 'order_total' => 0]))
            @php($paymentData = $paidByCurrency->get($currency))
            @php($paid = (float) ($paymentData->paid_total ?? 0))
            <tr>
                <td>{{ $currency }}</td>
                <td>{{ $orderData['order_count'] }}</td>
                <td>{{ number_format((float)$orderData['order_total'], 2) }}</td>
                <td>{{ (int)($paymentData->payment_count ?? 0) }}</td>
                <td>{{ number_format($paid, 2) }}</td>
                <td>{{ number_format(max(0, (float)$orderData['order_total'] - $paid), 2) }}</td>
            </tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">No purchase orders or payments found.</td></tr>@endforelse
        </tbody>
    </table></div></div>
    <small class="text-muted d-block mt-2">*Indicative only. Assumes each purchase order's line_total is the full order value and that payment records use the same currency. Does not account for taxes, credits, refunds, partial receipts, or supplier statements.</small>
</div>
@endsection

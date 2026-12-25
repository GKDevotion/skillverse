@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Allocate Payments</h1><p class="text-muted">{{ $invoice->invoice_number }} · {{ $invoice->currency }} {{ number_format((float)$invoice->invoice_total,2) }}</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card mb-3"><div class="card-body"><form method="POST" action="{{ route('focus-zone-invoice-payment-allocations.store',$invoice) }}">@csrf
<div class="row g-2"><div class="col-md-7"><label class="form-label">Payment (same currency only)</label><select name="payment_id" class="form-select" required><option value="">Select payment</option>@foreach($payments as $payment)@php($remaining=max(0,(float)$payment->amount-(float)($allocatedByPayment[$payment->id]??0)))@if($remaining>0)<option value="{{ $payment->id }}">#{{ $payment->id }} · {{ $payment->paid_on?->format('d M Y') }} · {{ $payment->currency }} {{ number_format($remaining,2) }}</option>@endif @endforeach</select></div><div class="col-md-3"><label class="form-label">Allocate amount</label><input name="allocated_amount" type="number" min="0.01" step="0.01" class="form-control" required></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Allocate</button></div></div></form></div></div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Payment ID</th><th>Allocated amount</th><th></th></tr></thead><tbody>
@forelse($allocations as $allocation)<tr><td>#{{ $allocation->payment_id }}</td><td>{{ $invoice->currency }} {{ number_format((float)$allocation->allocated_amount,2) }}</td><td><form method="POST" action="{{ route('focus-zone-invoice-payment-allocations.destroy',[$invoice,$allocation]) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr>
@empty<tr><td colspan="3" class="text-center text-muted py-4">No payment allocations yet.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

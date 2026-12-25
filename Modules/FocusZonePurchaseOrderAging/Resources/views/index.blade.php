@extends('layouts.app')
@section('content')
<div class="container py-4">
<h1 class="h4">Purchase Order Due & Aging Overview</h1>
<p class="text-muted">Indicative due-date view based on expected_on, order line_total and manually recorded payments.</p>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0">
<thead><tr><th>Order</th><th>Expected date</th><th>Age bucket</th><th>Order value</th><th>Paid</th><th>Balance</th></tr></thead><tbody>
@forelse($rows as $row)
<tr><td>{{ $row['order']->order_number ?? ('Order #'.$row['order']->id) }}</td><td>{{ $row['order']->expected_on ? \Illuminate\Support\Carbon::parse($row['order']->expected_on)->format('d M Y') : '—' }}</td><td>{{ $row['bucket'] }}</td><td>{{ $row['currency'] }} {{ number_format($row['total'],2) }}</td><td>{{ number_format($row['paid'],2) }}</td><td>{{ number_format($row['balance'],2) }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No purchase orders found.</td></tr>@endforelse
</tbody></table></div></div>
<div class="alert alert-info mt-3">This is an operational estimate, not an accounts-payable ledger. It does not model invoice due dates, taxes, credit notes, refunds or verified bank settlements.</div>
</div>
@endsection

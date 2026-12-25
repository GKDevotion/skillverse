@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Supplier Invoice vs Purchase Order</h1><p class="text-muted">Compares invoice total with linked purchase-order line total. Different currencies are not compared.</p>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Invoice</th><th>Supplier</th><th>PO</th><th>Invoice total</th><th>PO total</th><th>Variance</th></tr></thead><tbody>
@forelse($rows as $row)
<tr><td>{{ $row['invoice']->invoice_number }}</td><td>{{ $row['invoice']->supplier_name }}</td><td>{{ $row['order']->order_number ?? ('#'.$row['order']->id) }}</td>
<td>{{ $row['invoice']->currency }} {{ number_format((float)$row['invoice']->invoice_total,2) }}</td>
<td>{{ $row['order_currency'] }} {{ number_format($row['order_value'],2) }}</td>
<td>@if($row['comparable'])<span class="{{ abs($row['difference']) < 0.005 ? 'text-success' : 'text-danger' }}">{{ $row['difference'] > 0 ? '+' : '' }}{{ number_format($row['difference'],2) }} {{ $row['order_currency'] }}</span>@else<span class="text-warning">Currency mismatch</span>@endif</td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No linked supplier invoices found.</td></tr>@endforelse
</tbody></table></div></div>
<div class="alert alert-info mt-3">Variance is a simple total comparison, not a three-way match. It does not compare invoice line items, taxes, freight, received quantities or credits.</div>
</div>
@endsection

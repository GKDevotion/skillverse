@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Supplier Invoice Control</h1><p class="text-muted">Invoice-level balances are calculated from explicit payment allocations, not all payments recorded in the register.</p>
<div class="row g-3 mb-3">@foreach($totals as $currency=>$total)<div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $currency }} · {{ $total['count'] }} invoices</div><div class="h5 mb-1">Invoice value {{ number_format($total['invoice_total'],2) }}</div><div>Allocated {{ number_format($total['allocated'],2) }}</div><strong>Balance {{ number_format($total['balance'],2) }}</strong></div></div></div>@endforeach</div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Invoice</th><th>Supplier</th><th>Due date</th><th>Total</th><th>Allocated</th><th>Balance</th><th>Status</th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row['invoice']->invoice_number }}</td><td>{{ $row['invoice']->supplier_name }}</td><td>{{ $row['invoice']->due_date?->format('d M Y') ?? '—' }}</td><td>{{ $row['invoice']->currency }} {{ number_format((float)$row['invoice']->invoice_total,2) }}</td><td>{{ number_format($row['allocated'],2) }}</td><td>{{ number_format($row['balance'],2) }}</td><td>{{ $row['state'] }} @if($row['overdue_days']>0)<small class="text-danger">({{ $row['overdue_days'] }} days)</small>@endif</td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">No invoices recorded.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

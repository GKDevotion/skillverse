@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Adjusted Supplier Invoice Balances</h1><p class="text-muted">Outstanding balance = invoice total − allocated payments − applied credit notes. Currency totals remain separate.</p>
<div class="row g-3 mb-3">@foreach($currencyTotals as $currency=>$total)<div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ $currency }}</div><div>Gross {{ number_format($total['gross'],2) }}</div><div>Payments {{ number_format($total['paid'],2) }}</div><div>Credits {{ number_format($total['credits'],2) }}</div><strong>Outstanding {{ number_format($total['balance'],2) }}</strong></div></div></div>@endforeach</div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Invoice</th><th>Supplier</th><th>Due</th><th>Gross</th><th>Payments</th><th>Credits</th><th>Balance</th><th>Flag</th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row['invoice']->invoice_number }}</td><td>{{ $row['invoice']->supplier_name }}</td><td>{{ $row['invoice']->due_date?->format('d M Y') ?? '—' }}</td><td>{{ $row['invoice']->currency }} {{ number_format((float)$row['invoice']->invoice_total,2) }}</td><td>{{ number_format($row['paid'],2) }}</td><td>{{ number_format($row['credit'],2) }}</td><td>{{ number_format($row['balance'],2) }}</td><td>@if($row['overdue'])<span class="text-danger">Overdue</span>@elseif($row['balance']<=0.005)<span class="text-success">Settled</span>@else<span class="text-muted">Open</span>@endif</td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">No supplier invoices found.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

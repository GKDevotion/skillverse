@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Statement Reconciliation Insights</h1><p class="text-muted">Summary of manually entered supplier statement lines. Totals are grouped by currency and match status.</p>
<div class="card mb-3"><div class="card-header">By currency and match status</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Currency</th><th>Status</th><th>Lines</th><th>Debits</th><th>Credits</th><th>Net debit</th></tr></thead><tbody>
@forelse($totals as $row)<tr><td>{{ $row->currency }}</td><td>{{ ucfirst($row->match_status) }}</td><td>{{ $row->line_count }}</td><td>{{ number_format((float)$row->debit_total,2) }}</td><td>{{ number_format((float)$row->credit_total,2) }}</td><td>{{ number_format((float)$row->debit_total-(float)$row->credit_total,2) }}</td></tr>@empty<tr><td colspan="6" class="text-center text-muted">No statement entries.</td></tr>@endforelse
</tbody></table></div></div>
<div class="card"><div class="card-header">By supplier and currency</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Supplier</th><th>Currency</th><th>Lines</th><th>Debits</th><th>Credits</th><th>Net debit</th></tr></thead><tbody>
@forelse($suppliers as $row)<tr><td>{{ $row->supplier_name }}</td><td>{{ $row->currency }}</td><td>{{ $row->line_count }}</td><td>{{ number_format((float)$row->debit_total,2) }}</td><td>{{ number_format((float)$row->credit_total,2) }}</td><td>{{ number_format((float)$row->debit_total-(float)$row->credit_total,2) }}</td></tr>@empty<tr><td colspan="6" class="text-center text-muted">No supplier totals.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

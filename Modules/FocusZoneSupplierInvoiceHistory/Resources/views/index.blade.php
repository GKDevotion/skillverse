@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Invoice Status History</h1><p class="text-muted">{{ $invoice->invoice_number }} · {{ $invoice->supplier_name }}</p>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Changed</th><th>Previous status</th><th>New status</th><th>Note</th></tr></thead><tbody>
@forelse($history as $entry)<tr><td>{{ $entry->changed_at?->format('d M Y H:i') }}</td><td>{{ $entry->old_status ?: '—' }}</td><td>{{ $entry->new_status }}</td><td>{{ $entry->note ?: '—' }}</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted py-4">No history entries. Status history begins recording after this package is connected to invoice updates.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection

@extends('layouts.app')
@section('content')
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Supplier Invoices</h1><a class="btn btn-primary" href="{{ route('focus-zone-supplier-invoices.create') }}">Add invoice</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Invoice</th><th>Supplier</th><th>Date</th><th>Due</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($invoices as $invoice)<tr><td><a href="{{ route('focus-zone-supplier-invoices.show',$invoice) }}">{{ $invoice->invoice_number }}</a></td><td>{{ $invoice->supplier_name }}</td><td>{{ $invoice->invoice_date?->format('d M Y') }}</td><td>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</td><td>{{ $invoice->currency }} {{ number_format((float)$invoice->invoice_total,2) }}</td><td>{{ str_replace('_',' ',ucfirst($invoice->status)) }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No supplier invoices recorded.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $invoices->links() }}</div></div></div>
@endsection

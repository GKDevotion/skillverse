@extends('layouts.app')
@section('content')
<div class="container py-4"><div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Supplier Credit Notes</h1><a class="btn btn-primary" href="{{ route('focus-zone-supplier-credit-notes.create') }}">Add credit note</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Credit note</th><th>Supplier</th><th>Date</th><th>Total</th><th>Reason</th><th>Status</th></tr></thead><tbody>
@forelse($creditNotes as $creditNote)<tr><td><a href="{{ route('focus-zone-supplier-credit-notes.show',$creditNote) }}">{{ $creditNote->credit_note_number }}</a></td><td>{{ $creditNote->supplier_name }}</td><td>{{ $creditNote->credit_date?->format('d M Y') }}</td><td>{{ $creditNote->currency }} {{ number_format((float)$creditNote->credit_total,2) }}</td><td>{{ str_replace('_',' ',ucfirst($creditNote->reason)) }}</td><td>{{ ucfirst($creditNote->status) }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No credit notes recorded.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $creditNotes->links() }}</div></div></div>
@endsection

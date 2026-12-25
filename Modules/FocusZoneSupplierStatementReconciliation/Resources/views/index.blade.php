@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4 mb-3">Supplier Statement Reconciliation</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card mb-3"><div class="card-header">Add statement entry</div><div class="card-body"><form method="POST" action="{{ route('focus-zone-supplier-statements.store') }}">@csrf
<div class="row g-2">
<div class="col-md-3"><label class="form-label">Supplier</label><input name="supplier_name" class="form-control" required maxlength="160"></div>
<div class="col-md-2"><label class="form-label">Reference</label><input name="reference_number" class="form-control"></div>
<div class="col-md-2"><label class="form-label">Statement date</label><input type="date" name="statement_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
<div class="col-md-2"><label class="form-label">Entry type</label><select name="entry_type" class="form-select">@foreach(['invoice','payment','credit','adjustment'] as $type)<option value="{{ $type }}">{{ ucfirst($type) }}</option>@endforeach</select></div>
<div class="col-md-1"><label class="form-label">Debit</label><input type="number" step=".01" min="0" name="debit_amount" class="form-control" value="0"></div>
<div class="col-md-1"><label class="form-label">Credit</label><input type="number" step=".01" min="0" name="credit_amount" class="form-control" value="0"></div>
<div class="col-md-1"><label class="form-label">Currency</label><input name="currency" class="form-control" value="INR" maxlength="3" required></div>
<div class="col-md-4"><label class="form-label">Linked invoice (optional)</label><select name="invoice_id" class="form-select"><option value="">None</option>@foreach($invoices as $invoice)<option value="{{ $invoice->id }}">{{ $invoice->invoice_number }} · {{ $invoice->supplier_name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Description</label><input name="description" class="form-control" maxlength="500"></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Add entry</button></div></div></form></div></div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Date</th><th>Supplier</th><th>Reference</th><th>Type</th><th>Debit</th><th>Credit</th><th>Match</th><th></th></tr></thead><tbody>
@forelse($lines as $line)<tr><td>{{ $line->statement_date?->format('d M Y') }}</td><td>{{ $line->supplier_name }}</td><td>{{ $line->reference_number ?: '—' }}</td><td>{{ ucfirst($line->entry_type) }}</td><td>{{ $line->currency }} {{ number_format((float)$line->debit_amount,2) }}</td><td>{{ $line->currency }} {{ number_format((float)$line->credit_amount,2) }}</td><td><form method="POST" action="{{ route('focus-zone-supplier-statements.match',$line) }}">@csrf @method('PATCH')<select name="match_status" class="form-select form-select-sm" onchange="this.form.submit()">@foreach(['unmatched','matched','review'] as $status)<option value="{{ $status }}" @selected($line->match_status===$status)>{{ ucfirst($status) }}</option>@endforeach</select></form></td><td><form method="POST" action="{{ route('focus-zone-supplier-statements.destroy',$line) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">No statement entries recorded.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $lines->links() }}</div></div></div>
@endsection

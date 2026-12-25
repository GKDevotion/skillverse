@extends('layouts.app')
@section('content')
<div class="container py-4">
<h1 class="h4">Invoice Line Items</h1><p class="text-muted">{{ $invoice->invoice_number }} · {{ $invoice->supplier_name }} · Header total: {{ $invoice->currency }} {{ number_format((float)$invoice->invoice_total,2) }}</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card mb-3"><div class="card-body"><form method="POST" action="{{ route('focus-zone-supplier-invoice-lines.store',$invoice) }}">@csrf
<div class="row g-2"><div class="col-md-4"><label class="form-label">Description</label><input name="description" class="form-control" maxlength="240" required></div><div class="col-md-2"><label class="form-label">Quantity</label><input name="quantity" type="number" step="0.001" min="0.001" class="form-control" value="1" required></div><div class="col-md-2"><label class="form-label">Unit</label><input name="unit" class="form-control" maxlength="40"></div><div class="col-md-2"><label class="form-label">Unit price</label><input name="unit_price" type="number" step="0.01" min="0" class="form-control" required></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Add line</button></div></div>
</form></div></div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>#</th><th>Description</th><th>Quantity</th><th>Unit</th><th>Unit price</th><th>Line total</th><th></th></tr></thead><tbody>
@forelse($lines as $line)<tr><td>{{ $loop->iteration }}</td><td>{{ $line->description }}</td><td>{{ $line->quantity }}</td><td>{{ $line->unit ?: '—' }}</td><td>{{ number_format((float)$line->unit_price,2) }}</td><td>{{ number_format((float)$line->line_total,2) }}</td><td><form method="POST" action="{{ route('focus-zone-supplier-invoice-lines.destroy',[$invoice,$line]) }}" onsubmit="return confirm('Remove this line?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">No line items entered.</td></tr>@endforelse
</tbody></table></div></div>
<div class="alert alert-info mt-3">Line items are supporting detail only. They do not automatically recalculate the supplier invoice header total.</div>
</div>
@endsection

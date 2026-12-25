@extends('layouts.app')
@section('content')
<div class="container py-4"><a href="{{ route('focus-zone-supplier-invoices.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Back</a>
<h1 class="h4">Invoice {{ $invoice->invoice_number }}</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card mb-3"><div class="card-body"><dl class="row mb-0">
<dt class="col-sm-3">Supplier</dt><dd class="col-sm-9">{{ $invoice->supplier_name }}</dd>
<dt class="col-sm-3">Invoice date</dt><dd class="col-sm-9">{{ $invoice->invoice_date?->format('d M Y') }}</dd>
<dt class="col-sm-3">Due date</dt><dd class="col-sm-9">{{ $invoice->due_date?->format('d M Y') ?? '—' }}</dd>
<dt class="col-sm-3">Total</dt><dd class="col-sm-9">{{ $invoice->currency }} {{ number_format((float)$invoice->invoice_total,2) }}</dd>
<dt class="col-sm-3">Note</dt><dd class="col-sm-9">{{ $invoice->note ?: '—' }}</dd>
</dl></div></div>
<div class="card"><div class="card-body"><h2 class="h6">Update invoice status</h2><form method="POST" action="{{ route('focus-zone-supplier-invoices.update',$invoice) }}">@csrf @method('PATCH')
<div class="row g-2"><div class="col-md-4"><select name="status" class="form-select">@foreach(['received','under_review','approved','disputed','paid','void'] as $status)<option value="{{ $status }}" @selected($invoice->status===$status)>{{ str_replace('_',' ',ucfirst($status)) }}</option>@endforeach</select></div><div class="col-md-6"><input name="note" class="form-control" value="{{ $invoice->note }}" placeholder="Update note"></div><div class="col-md-2"><button class="btn btn-primary w-100">Update</button></div></div></form></div></div>
</div>
@endsection

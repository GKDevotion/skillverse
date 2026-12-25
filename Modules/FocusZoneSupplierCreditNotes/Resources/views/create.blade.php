@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4 mb-3">Record Supplier Credit Note</h1><div class="card"><div class="card-body">
<form method="POST" action="{{ route('focus-zone-supplier-credit-notes.store') }}">@csrf
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Credit note number</label><input name="credit_note_number" class="form-control" maxlength="100" required></div>
<div class="col-md-4"><label class="form-label">Supplier</label><input name="supplier_name" class="form-control" maxlength="160" required></div>
<div class="col-md-4"><label class="form-label">Linked invoice (optional)</label><select name="invoice_id" class="form-select"><option value="">Not linked</option>@foreach($invoices as $invoice)<option value="{{ $invoice->id }}">{{ $invoice->invoice_number }} · {{ $invoice->supplier_name }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Credit date</label><input type="date" name="credit_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
<div class="col-md-3"><label class="form-label">Credit total</label><input type="number" min="0.01" step="0.01" name="credit_total" class="form-control" required></div>
<div class="col-md-2"><label class="form-label">Currency</label><input name="currency" maxlength="3" class="form-control" value="INR" required></div>
<div class="col-md-4"><label class="form-label">Reason</label><select name="reason" class="form-select">@foreach(['returned_goods','price_adjustment','damaged_goods','short_delivery','discount','other'] as $reason)<option value="{{ $reason }}">{{ str_replace('_',' ',ucfirst($reason)) }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Note</label><textarea name="note" class="form-control" rows="2"></textarea></div>
<div class="col-12"><button class="btn btn-primary">Save credit note</button></div></div></form></div></div></div>
@endsection

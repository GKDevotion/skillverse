@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4 mb-3">Record Supplier Invoice</h1>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('focus-zone-supplier-invoices.store') }}">@csrf
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Invoice number</label><input name="invoice_number" class="form-control" maxlength="100" required value="{{ old('invoice_number') }}"></div>
<div class="col-md-4"><label class="form-label">Supplier</label><input name="supplier_name" class="form-control" maxlength="160" required value="{{ old('supplier_name') }}"></div>
<div class="col-md-4"><label class="form-label">Linked purchase order (optional)</label><select name="purchase_order_id" class="form-select"><option value="">Not linked</option>@foreach($orders as $order)<option value="{{ $order->id }}" @selected(old('purchase_order_id')==$order->id)>{{ $order->order_number ?? ('Order #'.$order->id) }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Invoice date</label><input type="date" name="invoice_date" class="form-control" required value="{{ old('invoice_date',now()->toDateString()) }}"></div>
<div class="col-md-3"><label class="form-label">Due date</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}"></div>
<div class="col-md-3"><label class="form-label">Invoice total</label><input type="number" min="0.01" step="0.01" name="invoice_total" class="form-control" required value="{{ old('invoice_total') }}"></div>
<div class="col-md-3"><label class="form-label">Currency</label><input name="currency" maxlength="3" class="form-control" value="{{ old('currency','INR') }}" required></div>
<div class="col-12"><label class="form-label">Note</label><textarea name="note" class="form-control" rows="2">{{ old('note') }}</textarea></div>
<div class="col-12"><button class="btn btn-primary">Save invoice</button> <a class="btn btn-outline-secondary" href="{{ route('focus-zone-supplier-invoices.index') }}">Cancel</a></div>
</div></form></div></div></div>
@endsection

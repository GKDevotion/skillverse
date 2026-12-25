@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Supplier Quotes</h2><p class="text-muted">Collect and compare supplier prices for your inventory items. Saving a quote does not place an order.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>@endif
<div class="card card-body mb-4"><h5>Add supplier quote</h5><form method="POST" action="{{route('focus-zone-supplier-quotes.store')}}">@csrf
<div class="row g-2"><div class="col-md-4"><select class="form-select" name="inventory_item_id" required><option value="">Select inventory item</option>@foreach($items as $i)<option value="{{$i->id}}">{{$i->item_name}}</option>@endforeach</select></div>
<div class="col-md-4"><select class="form-select" name="supplier_id" required><option value="">Select supplier</option>@foreach($suppliers as $s)<option value="{{$s->id}}">{{$s->supplier_name}}</option>@endforeach</select></div>
<div class="col-md-4"><input class="form-control" name="quoted_item_name" placeholder="Quoted product / model" required maxlength="150"></div>
<div class="col-md-3"><input class="form-control" type="number" name="unit_price" min="0" step="0.01" placeholder="Unit price" required></div>
<div class="col-md-2"><input class="form-control" name="currency" value="INR" maxlength="3" required></div>
<div class="col-md-2"><input class="form-control" type="number" name="minimum_quantity" min="1" value="1" required></div>
<div class="col-md-2"><input class="form-control" type="date" name="quoted_on" value="{{date('Y-m-d')}}" required></div>
<div class="col-md-3"><input class="form-control" type="date" name="valid_until"></div>
<div class="col-md-4"><input class="form-control" name="reference_number" placeholder="Quote reference"></div>
<div class="col-md-8"><input class="form-control" name="terms" placeholder="Delivery, warranty or payment terms"></div>
<div class="col-12"><button class="btn btn-primary">Save quote</button></div></div></form></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Item</th><th>Supplier</th><th>Unit price</th><th>MOQ</th><th>Validity</th><th>Status</th></tr></thead><tbody>
@forelse($quotes as $q)<tr><td><strong>{{$q->quoted_item_name}}</strong><div class="small text-muted">Inventory #{{$q->inventory_item_id}} · {{$q->reference_number}}</div></td>
<td>{{$names[$q->supplier_id]??'Supplier #'.$q->supplier_id}}</td><td>{{$q->currency}} {{$q->unit_price}}</td><td>{{$q->minimum_quantity}}</td><td>{{$q->valid_until?->format('d M Y')??'Not specified'}}</td><td><span class="badge bg-secondary">{{$q->status}}</span></td></tr>
@empty<tr><td colspan="6">No quotes saved.</td></tr>@endforelse</tbody></table></div>{{ $quotes->links() }}</div>
@endsection

@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Review Supplier Quotes</h2><p class="text-muted">Select one preferred quote per inventory item or reject quotes. A selection is not a purchase order.</p>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Inventory item</th><th>Quoted product</th><th>Supplier ID</th><th>Price</th><th>MOQ</th><th>Valid until</th><th>Decision</th></tr></thead><tbody>
@forelse($quotes as $q)<tr><td>#{{$q->inventory_item_id}}</td><td>{{$q->quoted_item_name}}</td><td>{{$q->supplier_id}}</td><td>{{$q->currency}} {{$q->unit_price}}</td><td>{{$q->minimum_quantity}}</td><td>{{$q->valid_until?->format('d M Y')??'—'}}</td><td><form method="POST" action="{{route('focus-zone-quote-decisions.decide',$q)}}" class="d-flex gap-1">@csrf @method('PATCH')
<button class="btn btn-sm btn-success" name="decision" value="selected">Select</button><button class="btn btn-sm btn-outline-danger" name="decision" value="rejected">Reject</button></form></td></tr>
@empty<tr><td colspan="7">No pending quotes.</td></tr>@endforelse</tbody></table></div>{{ $quotes->links() }}</div>
@endsection
